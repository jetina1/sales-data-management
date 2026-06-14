<?php

namespace App\Http\Controllers\Api;

use App\Enums\DataEntryQueueStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\DataEntry\UpdateDataEntryQueueStatusRequest;
use App\Http\Resources\DataEntryQueueResource;
use App\Models\DataEntryQueueItem;
use App\Models\User;
use App\Services\AgentShortCodeService;
use App\Services\DataEntryQueueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataEntryQueueController extends Controller
{
    public function __construct(
        protected DataEntryQueueService $service,
        protected AgentShortCodeService $shortCodeService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', DataEntryQueueItem::class);

        $query = DataEntryQueueItem::query()
            ->registrationSubmissions()
            ->with(['merchant', 'assignee', 'creator'])
            ->latest();

        if ($request->user()->isFieldCollector()) {
            $query->forCollector($request->user()->id);
        } elseif ($request->user()->isDataEntryOfficer()) {
            $query->forOfficer($request->user()->id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%")
                    ->orWhere('external_reference', 'like', "%{$search}%");
            });
        }

        return DataEntryQueueResource::collection($query->paginate(50));
    }

    public function board(Request $request): JsonResponse
    {
        $this->authorize('viewAny', DataEntryQueueItem::class);

        $user = $request->user();
        $query = DataEntryQueueItem::query()
            ->registrationSubmissions()
            ->with(['merchant', 'assignee', 'collector', 'salesRegistration'])
            ->latest();

        if ($user->isFieldCollector()) {
            $query->forCollector($user->id);
        } elseif ($user->isDataEntryOfficer()) {
            $query->forOfficer($user->id);
        }

        $items = $query->get();

        $grouped = [
            'todo' => DataEntryQueueResource::collection(
                $items->where('status', DataEntryQueueStatus::Todo)->values()
            ),
            'doing' => DataEntryQueueResource::collection(
                $items->where('status', DataEntryQueueStatus::Doing)->values()
            ),
            'submitted' => DataEntryQueueResource::collection(
                $items->where('status', DataEntryQueueStatus::Submitted)->values()
            ),
        ];

        return response()->json([
            'columns' => $grouped,
            'stats' => $this->service->statsForUser($user),
            'short_code_quota' => $this->service->shortCodeQuotaSummary(),
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $this->authorize('viewAny', DataEntryQueueItem::class);

        return response()->json($this->service->statsForUser($request->user()));
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', DataEntryQueueItem::class);

        return response()->json([
            'message' => 'Documents are created only through agent/merchant registration forms.',
        ], 403);
    }

    public function updateStatus(UpdateDataEntryQueueStatusRequest $request, DataEntryQueueItem $entryQueue): DataEntryQueueResource
    {
        $this->authorize('updateStatus', $entryQueue);

        $validated = $request->validated();

        $updated = $this->service->transition(
            $entryQueue,
            DataEntryQueueStatus::from($validated['status']),
            $request->user(),
            $validated
        );

        $quotaWarning = $this->service->consumeQuotaWarning();

        return (new DataEntryQueueResource($updated))
            ->additional(array_filter([
                'warning' => $quotaWarning
                    ? $this->shortCodeService->lowQuotaWarningMessage($quotaWarning)
                    : null,
            ]));
    }

    public function download(DataEntryQueueItem $entryQueue): StreamedResponse
    {
        $this->authorize('view', $entryQueue);

        return Storage::disk('public')->download($entryQueue->file_path, $entryQueue->file_name);
    }

    public function form(DataEntryQueueItem $entryQueue): JsonResponse
    {
        $this->authorize('view', $entryQueue);

        $entryQueue->load(['salesRegistration.documents', 'merchant']);

        $reg = $entryQueue->salesRegistration;
        $fields = [];
        $documents = [];

        if ($reg) {
            $isAgent = $reg->type->value === 'agent';
            $fields = [
                ['label' => 'Registration Date', 'value' => $reg->registration_date?->format('Y-m-d')],
                ['label' => 'Sales Name', 'value' => $reg->sales_name],
                ['label' => 'Sales Phone Number', 'value' => $reg->sales_phone_number],
            ];

            if ($isAgent) {
                $fields = array_merge($fields, [
                    ['label' => 'Registration Type', 'value' => $reg->registration_scope?->label()],
                    ['label' => 'Parent Short Code', 'value' => $reg->parent_short_code],
                    ['label' => 'TIN Number', 'value' => $reg->tin_number],
                    ['label' => 'Trade Licence Number', 'value' => $reg->trade_licence_number],
                    ['label' => 'Organization Name', 'value' => $reg->organization_name],
                    ['label' => 'Owner Name', 'value' => $reg->owner_name],
                    ['label' => 'Region', 'value' => $reg->region],
                    ['label' => 'District', 'value' => $reg->district],
                    ['label' => 'Street', 'value' => $reg->city],
                    ['label' => 'Phone Number', 'value' => $reg->phone_number],
                ]);
            } else {
                $fields = array_merge($fields, [
                    ['label' => 'Agent Short Code', 'value' => $reg->agent_code],
                    ['label' => 'Agent Name', 'value' => $reg->agent_name],
                    ['label' => 'Region', 'value' => $reg->region],
                    ['label' => 'Business Type', 'value' => $reg->business_type?->label()],
                    ['label' => 'Merchant Organization Name', 'value' => $reg->organization_name],
                    ['label' => 'Trade Licence Number', 'value' => $reg->trade_licence_number],
                    ['label' => 'Kebele', 'value' => $reg->kebele],
                    ['label' => 'Merchant Phone Number', 'value' => $reg->phone_number],
                ]);
            }

            $fields[] = ['label' => 'Reference Code', 'value' => $reg->reference_code];
            if ($reg->cbe_short_code) {
                $fields[] = ['label' => 'CBE Short Code (submitted)', 'value' => $reg->cbe_short_code];
            }

            $documents = $reg->documents->map(fn ($doc) => [
                'label' => $doc->label(),
                'file_name' => $doc->file_name,
                'preview_url' => $doc->previewUrl(),
                'is_image' => $doc->isImage(),
                'is_pdf' => $doc->isPdf(),
            ])->values()->all();
        } else {
            $fields = [
                ['label' => 'Title', 'value' => $entryQueue->title],
                ['label' => 'Reference Code', 'value' => $entryQueue->reference_code],
                ['label' => 'Description', 'value' => $entryQueue->description],
            ];
        }

        return response()->json([
            'reference_code' => $entryQueue->reference_code,
            'title' => $entryQueue->title,
            'type_label' => $reg?->type->label(),
            'fields' => $fields,
            'documents' => $documents,
        ]);
    }

    public function assignees(): JsonResponse
    {
        return response()->json($this->service->activeDataEntryOfficers());
    }

    public function distribute(Request $request): JsonResponse
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        $validated = $request->validate([
            'item_ids' => ['nullable', 'array'],
            'item_ids.*' => ['integer', 'exists:data_entry_queue,id'],
        ]);

        try {
            $result = $this->service->distributePending(
                $request->user(),
                $validated['item_ids'] ?? null
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => $result['distributed'] > 0
                ? "Distributed {$result['distributed']} document(s) across {$result['officers']} data entry officer(s)."
                : 'No unassigned documents to distribute.',
            ...$result,
        ]);
    }

    public function assign(Request $request, DataEntryQueueItem $entryQueue): DataEntryQueueResource
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        $validated = $request->validate([
            'assigned_to' => ['required', 'exists:users,id'],
        ]);

        try {
            $item = $this->service->assignTo(
                $request->user(),
                $entryQueue,
                (int) $validated['assigned_to']
            );
        } catch (\InvalidArgumentException $e) {
            abort(422, $e->getMessage());
        }

        return new DataEntryQueueResource($item);
    }

    public function tracking(Request $request): JsonResponse
    {
        $this->authorize('viewTracking', DataEntryQueueItem::class);

        $data = $this->service->workforceTracking();
        $data['invalid_items'] = DataEntryQueueResource::collection($data['invalid_items']);

        return response()->json($data);
    }

    public function pending(Request $request): AnonymousResourceCollection
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        $items = DataEntryQueueItem::query()
            ->registrationSubmissions()
            ->with(['creator', 'collector', 'assignee', 'salesRegistration'])
            ->collectorSubmissions()
            ->where('status', DataEntryQueueStatus::Todo)
            ->whereNull('assigned_to')
            ->latest()
            ->paginate(20);

        return DataEntryQueueResource::collection($items);
    }

    public function notifySales(Request $request, DataEntryQueueItem $entryQueue): JsonResponse
    {
        $this->authorize('notifySales', $entryQueue);

        try {
            $item = $this->service->notifySalesOfInvalid($entryQueue, $request->user());
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Sales representative has been notified to correct this registration.',
            'item' => new DataEntryQueueResource($item),
        ]);
    }

    public function destroy(DataEntryQueueItem $entryQueue): JsonResponse
    {
        $this->authorize('delete', $entryQueue);
        Storage::disk('public')->delete($entryQueue->file_path);
        $entryQueue->delete();

        return response()->json(['message' => 'Queue item deleted']);
    }
}
