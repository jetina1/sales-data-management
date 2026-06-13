<?php

namespace App\Http\Controllers;

use App\Enums\BusinessType;
use App\Enums\MerchantDocumentType;
use App\Enums\MerchantStatus;
use App\Enums\NationalIdType;
use App\Http\Requests\Merchant\SaveMerchantDraftRequest;
use App\Http\Requests\Merchant\StoreMerchantRequest;
use App\Http\Requests\Merchant\UpdateMerchantRequest;
use App\Http\Requests\Merchant\VerifyMerchantRequest;
use App\Models\Branch;
use App\Models\BusinessSector;
use App\Models\Merchant;
use App\Repositories\Eloquent\GeographyRepository;
use App\Repositories\Eloquent\MerchantRepository;
use App\Services\MerchantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantController extends Controller
{
    public function __construct(
        protected MerchantRepository $repository,
        protected MerchantService $service,
        protected GeographyRepository $geography,
    ) {}

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Merchant::class);

        if (auth()->user()->isFieldCollector()) {
            return redirect()->route('sales.register');
        }

        return view('merchants.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Merchant::class);

        if ($request->boolean('save_draft')) {
            $formRequest = SaveMerchantDraftRequest::createFrom($request);
            $formRequest->setContainer(app())->setRedirector(app('redirect'));
            $formRequest->validateResolved();

            $merchant = $this->service->saveDraft(
                null,
                $formRequest->validated(),
                $request->file('documents', []),
                $request->user()->id
            );

            return redirect()->route('merchants.edit', $merchant)
                ->with('success', "Draft saved — {$merchant->application_id}");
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

        return redirect()->route('merchants.show', $merchant)
            ->with('success', $request->boolean('submit')
                ? 'Merchant application submitted for review.'
                : 'Merchant application saved.');
    }

    public function edit(Merchant $merchant): View
    {
        $this->authorize('update', $merchant);

        $merchant->load(['address', 'bankAccount', 'operator', 'documents']);

        return view('merchants.edit', $this->formData($merchant));
    }

    public function update(Request $request, Merchant $merchant): RedirectResponse
    {
        $this->authorize('update', $merchant);

        if ($request->boolean('save_draft')) {
            $formRequest = SaveMerchantDraftRequest::createFrom($request);
            $formRequest->setContainer(app())->setRedirector(app('redirect'));
            $formRequest->validateResolved();

            $merchant = $this->service->saveDraft(
                $merchant,
                $formRequest->validated(),
                $request->file('documents', []),
                $request->user()->id
            );

            return back()->with('success', 'Draft saved.');
        }

        $formRequest = UpdateMerchantRequest::createFrom($request);
        $formRequest->setContainer(app())->setRedirector(app('redirect'));
        $formRequest->validateResolved();

        $merchant = $this->service->update(
            $merchant,
            $formRequest->validated(),
            $request->file('documents', [])
        );

        if ($request->boolean('submit')) {
            $merchant = $this->service->submit($merchant, $request->user()->id);
        }

        return redirect()->route('merchants.show', $merchant)
            ->with('success', $request->boolean('submit')
                ? 'Merchant application submitted for review.'
                : 'Merchant application updated.');
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Merchant::class);
        $filters = $request->only(['search', 'status', 'region_id']);

        if ($request->user()->isFieldCollector()) {
            $filters['sales_rep_id'] = $request->user()->id;
        }

        return view('merchants.index', [
            'merchants' => $this->repository->paginate(15, $filters),
            'filters' => $filters,
            'statuses' => MerchantStatus::cases(),
        ]);
    }

    public function drafts(Request $request): View
    {
        $this->authorize('viewAny', Merchant::class);

        if ($request->user()->isDataEntryOfficer()) {
            abort(403);
        }

        $filters = array_merge($request->only(['search']), ['editable_only' => true]);

        if ($request->user()->isFieldCollector()) {
            $filters['sales_rep_id'] = $request->user()->id;
        }

        return view('merchants.drafts', [
            'merchants' => $this->repository->paginate(15, $filters),
        ]);
    }

    public function reviewQueue(Request $request): View
    {
        $this->authorize('viewAny', Merchant::class);

        if ($request->user()->isDataEntryOfficer()) {
            abort(403);
        }

        return view('merchants.review', [
            'merchants' => $this->repository->paginate(15, array_merge(
                $request->only(['search']),
                ['status' => MerchantStatus::Submitted->value]
            )),
        ]);
    }

    public function show(Merchant $merchant): View
    {
        $this->authorize('view', $merchant);

        $merchant->load([
            'address.region', 'address.zone', 'address.district', 'address.kebele',
            'bankAccount.branch', 'operator', 'documents', 'businessSector',
            'salesRep', 'statusHistory.user', 'comments.user', 'reviewer',
        ]);

        return view('merchants.show', compact('merchant'));
    }

    public function verify(VerifyMerchantRequest $request, Merchant $merchant): RedirectResponse
    {
        $userId = $request->user()->id;

        try {
            match ($request->action) {
                'approve' => $this->service->approve(
                    $merchant,
                    $userId,
                    $request->input('verification_checklist', []),
                    $request->comment
                ),
                'reject' => $this->service->reject($merchant, $userId, $request->comment ?? ''),
                'return' => $this->service->returnForCorrection($merchant, $userId, $request->comment ?? ''),
                'review' => $this->service->moveToReview($merchant, $userId, $request->comment),
                default => null,
            };
        } catch (\InvalidArgumentException|\App\Exceptions\ReviewStateException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('merchants.show', $merchant)
            ->with('success', 'Merchant application updated.');
    }

    public function destroy(Merchant $merchant): RedirectResponse
    {
        $this->authorize('delete', $merchant);

        foreach ($merchant->documents as $doc) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
        }
        $merchant->delete();

        return redirect()->route('merchants.drafts')->with('success', 'Draft deleted.');
    }

  /**
   * @return array<string, mixed>
   */
    protected function formData(?Merchant $merchant = null): array
    {
        $zones = collect();
        $districts = collect();
        $kebeles = collect();

        if ($merchant?->address?->region_id) {
            $zones = $this->geography->zonesByRegion($merchant->address->region_id);
        }
        if ($merchant?->address?->zone_id) {
            $districts = $this->geography->districtsByZone($merchant->address->zone_id);
        }
        if ($merchant?->address?->district_id) {
            $kebeles = $this->geography->kebelesByDistrict($merchant->address->district_id);
        }

        return [
            'merchant' => $merchant,
            'regions' => $this->geography->allRegions(),
            'zones' => $zones,
            'districts' => $districts,
            'kebeles' => $kebeles,
            'branches' => Branch::where('is_active', true)->orderBy('name')->get(),
            'sectors' => BusinessSector::where('is_active', true)->orderBy('name')->get(),
            'businessTypes' => BusinessType::cases(),
            'idTypes' => NationalIdType::cases(),
            'mandatoryDocs' => MerchantDocumentType::mandatoryTypes(),
            'companyDocs' => MerchantDocumentType::companyTypes(),
            'optionalDocs' => MerchantDocumentType::optionalTypes(),
        ];
    }
}
