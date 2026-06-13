<?php

namespace App\Http\Controllers\Api;

use App\Enums\RecordStatus;
use App\Http\Controllers\Concerns\HandlesReviewLock;
use App\Http\Controllers\Controller;
use App\Http\Requests\Record\StoreFieldRecordRequest;
use App\Http\Requests\Record\UpdateFieldRecordRequest;
use App\Http\Requests\Record\VerifyFieldRecordRequest;
use App\Http\Resources\FieldRecordResource;
use App\Models\FieldRecord;
use App\Repositories\Eloquent\FieldRecordRepository;
use App\Services\FieldRecordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FieldRecordController extends Controller
{
    use HandlesReviewLock;

    public function __construct(
        protected FieldRecordRepository $repository,
        protected FieldRecordService $service,
    ) {
        $this->authorizeResource(FieldRecord::class, 'record');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only([
            'search', 'status', 'region_id', 'zone_id', 'district_id',
            'collector_id', 'date_from', 'date_to', 'category',
        ]);

        if ($request->user()->isFieldCollector()) {
            $filters['collector_id'] = $request->user()->id;
        }

        return FieldRecordResource::collection(
            $this->repository->paginate(15, $filters)
        );
    }

    public function store(StoreFieldRecordRequest $request): FieldRecordResource
    {
        $record = $this->service->create(
            $request->validated(),
            $request->file('attachments')
        );

        return new FieldRecordResource($record);
    }

    public function show(FieldRecord $record): FieldRecordResource
    {
        $record->load(['collector', 'region', 'zone', 'district', 'kebele', 'attachments', 'verifier', 'reviewer']);

        return new FieldRecordResource($record);
    }

    public function update(UpdateFieldRecordRequest $request, FieldRecord $record): FieldRecordResource
    {
        $updated = $this->service->update(
            $record->id,
            $request->validated(),
            $request->file('attachments'),
            $request->input('updated_at'),
        );

        return new FieldRecordResource($updated);
    }

    public function destroy(FieldRecord $record): JsonResponse
    {
        $this->service->delete($record->id);

        return response()->json(['message' => 'Record deleted']);
    }

    public function verificationQueue(Request $request): AnonymousResourceCollection
    {
        $this->authorize('access-verification');

        $records = $this->repository->paginate(15, array_merge(
            $request->only(['search', 'region_id', 'district_id']),
            ['status' => RecordStatus::UnderReview->value]
        ));
        $records->getCollection()->load(['collector', 'reviewer']);

        return FieldRecordResource::collection($records);
    }

    public function claimReview(Request $request, FieldRecord $record): FieldRecordResource
    {
        return new FieldRecordResource($this->claimFieldRecordReview($request, $record));
    }

    public function releaseReview(Request $request, FieldRecord $record): JsonResponse
    {
        return $this->releaseFieldRecordReview($request, $record);
    }

    public function verify(VerifyFieldRecordRequest $request, FieldRecord $record): FieldRecordResource
    {
        if ($request->action === 'approve') {
            $updated = $this->service->approve($record->id, $request->user()->id, $request->verification_comment);
        } else {
            $updated = $this->service->reject($record->id, $request->user()->id, $request->verification_comment);
        }

        return new FieldRecordResource($updated->load(['region', 'zone', 'district', 'collector']));
    }
}
