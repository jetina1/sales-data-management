<?php

namespace App\Http\Controllers\Api;

use App\Enums\MerchantStatus;
use App\Http\Controllers\Concerns\HandlesReviewLock;
use App\Http\Controllers\Controller;
use App\Http\Requests\Merchant\SaveMerchantDraftRequest;
use App\Http\Requests\Merchant\StoreMerchantRequest;
use App\Http\Requests\Merchant\UpdateMerchantRequest;
use App\Http\Requests\Merchant\VerifyMerchantRequest;
use App\Http\Resources\MerchantResource;
use App\Models\Merchant;
use App\Repositories\Eloquent\MerchantRepository;
use App\Services\MerchantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    use HandlesReviewLock;

    public function __construct(
        protected MerchantRepository $repository,
        protected MerchantService $service,
    ) {
        $this->authorizeResource(Merchant::class, 'merchant');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only([
            'search', 'status', 'business_type', 'region_id',
            'sales_rep_id', 'date_from', 'date_to', 'business_sector_id',
        ]);

        if ($request->user()->isFieldCollector()) {
            $filters['sales_rep_id'] = $request->user()->id;
        }

        return MerchantResource::collection(
            $this->repository->paginate(15, $filters)
        );
    }

    public function store(Request $request): MerchantResource
    {
        if ($request->boolean('save_draft')) {
            $validated = $this->validateDraft($request);

            return new MerchantResource(
                $this->service->saveDraft(null, $validated, $request->file('documents', []), $request->user()->id)
            );
        }

        $formRequest = StoreMerchantRequest::createFrom($request);
        $formRequest->setContainer(app())->setRedirector(app('redirect'));
        $formRequest->validateResolved();

        $merchant = $this->service->create(
            $formRequest->validated(),
            $request->user()->id,
            $request->file('documents', [])
        );

        if ($request->boolean('submit')) {
            $merchant = $this->service->submit($merchant, $request->user()->id);
        }

        return new MerchantResource($merchant);
    }

    public function show(Merchant $merchant): MerchantResource
    {
        $merchant->load([
            'address.region', 'address.zone', 'address.district', 'address.kebele',
            'bankAccount.branch', 'operator', 'documents', 'businessSector',
            'salesRep', 'statusHistory.user', 'comments.user',
        ]);

        return new MerchantResource($merchant);
    }

    public function update(Request $request, Merchant $merchant): MerchantResource
    {
        if ($request->boolean('save_draft')) {
            $validated = $this->validateDraft($request, $merchant);

            return new MerchantResource(
                $this->service->saveDraft($merchant, $validated, $request->file('documents', []), $request->user()->id)
            );
        }

        $formRequest = UpdateMerchantRequest::createFrom($request);
        $formRequest->setContainer(app())->setRedirector(app('redirect'));
        $formRequest->validateResolved();

        $updated = $this->service->update(
            $merchant,
            $formRequest->validated(),
            $request->file('documents', [])
        );

        if ($request->boolean('submit')) {
            $updated = $this->service->submit($updated, $request->user()->id);
        }

        return new MerchantResource($updated);
    }

    public function claimReview(Request $request, Merchant $merchant): MerchantResource
    {
        return new MerchantResource($this->claimMerchantReview($request, $merchant));
    }

    public function releaseReview(Request $request, Merchant $merchant): JsonResponse
    {
        return $this->releaseMerchantReview($request, $merchant);
    }

    public function destroy(Merchant $merchant): JsonResponse
    {
        foreach ($merchant->documents as $doc) {
            Storage::disk('public')->delete($doc->file_path);
        }
        $merchant->delete();

        return response()->json(['message' => 'Merchant application deleted']);
    }

    public function submit(Request $request, Merchant $merchant): MerchantResource
    {
        $this->authorize('submit', $merchant);

        return new MerchantResource(
            $this->service->submit($merchant, $request->user()->id)
        );
    }

    public function verify(VerifyMerchantRequest $request, Merchant $merchant): MerchantResource
    {
        $userId = $request->user()->id;

        $updated = match ($request->action) {
            'approve' => $this->service->approve(
                $merchant,
                $userId,
                $request->input('verification_checklist', []),
                $request->comment
            ),
            'reject' => $this->service->reject($merchant, $userId, $request->comment ?? ''),
            'return' => $this->service->returnForCorrection($merchant, $userId, $request->comment ?? ''),
            'activate' => $this->service->activate($merchant, $userId),
            'review' => $this->service->moveToReview($merchant, $userId, $request->comment),
            default => $merchant,
        };

        return new MerchantResource($updated);
    }

    public function drafts(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Merchant::class);

        if ($request->user()->isDataEntryOfficer()) {
            return MerchantResource::collection(
                new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15)
            );
        }

        $filters = array_merge(
            $request->only(['search']),
            ['editable_only' => true]
        );

        if ($request->user()->isFieldCollector()) {
            $filters['sales_rep_id'] = $request->user()->id;
        }

        return MerchantResource::collection(
            $this->repository->paginate(15, $filters)
        );
    }

    public function reviewQueue(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Merchant::class);

        $merchants = $this->repository->paginate(15, array_merge(
            $request->only(['search', 'region_id']),
            ['status' => MerchantStatus::Submitted->value]
        ));
        $merchants->getCollection()->load(['salesRep', 'reviewer']);

        return MerchantResource::collection($merchants);
    }

    protected function validateDraft(Request $request, ?Merchant $merchant = null): array
    {
        $formRequest = SaveMerchantDraftRequest::createFrom($request);
        $formRequest->setContainer(app())->setRedirector(app('redirect'));
        if ($merchant && $request->route()) {
            $request->route()->setParameter('merchant', $merchant);
        }
        $formRequest->validateResolved();

        return $formRequest->validated();
    }

    public function options(): JsonResponse
    {
        return response()->json([
            'business_types' => collect(\App\Enums\BusinessType::cases())->map(fn ($t) => [
                'value' => $t->value,
                'label' => $t->label(),
            ]),
            'id_types' => collect(\App\Enums\NationalIdType::cases())->map(fn ($t) => [
                'value' => $t->value,
                'label' => $t->label(),
            ]),
            'document_types' => collect(\App\Enums\MerchantDocumentType::cases())->map(fn ($t) => [
                'value' => $t->value,
                'label' => $t->label(),
                'mandatory' => in_array($t, \App\Enums\MerchantDocumentType::mandatoryTypes(), true),
                'company' => in_array($t, \App\Enums\MerchantDocumentType::companyTypes(), true),
            ]),
            'statuses' => collect(MerchantStatus::cases())->map(fn ($s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ]),
        ]);
    }
}
