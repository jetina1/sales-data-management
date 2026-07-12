<?php

namespace App\Http\Controllers;

use App\Enums\DataEntryQueueStatus;
use App\Enums\UserRole;
use App\Http\Requests\DataEntry\UpdateDataEntryQueueStatusRequest;
use App\Models\DataEntryQueueItem;
use App\Models\Merchant;
use App\Models\User;
use App\Services\AgentShortCodeService;
use App\Services\DataEntryQueueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataEntryQueueController extends Controller
{
    public function __construct(
        protected DataEntryQueueService $service,
        protected AgentShortCodeService $shortCodeService,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $this->authorize('viewAny', DataEntryQueueItem::class);

        $user = $request->user();

        if ($user->isFieldCollector()) {
            return view('entry-queue.submissions', [
                'items' => DataEntryQueueItem::forCollector($user->id)
                    ->registrationSubmissions()
                    ->with(['assignee', 'salesRegistration'])
                    ->latest()
                    ->paginate(20),
                'stats' => $this->service->statsForUser($user),
            ]);
        }

        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor)) {
            return view('entry-queue.tracking', [
                'tracking' => $this->service->workforceTracking(),
                'shortCodeQuota' => $this->service->shortCodeQuotaSummary(),
            ]);
        }

        $query = DataEntryQueueItem::query()
            ->registrationSubmissions()
            ->with(['merchant', 'assignee', 'salesRegistration'])
            ->where('assigned_to', $user->id)
            ->latest();

        return view('entry-queue.index', [
            'todo' => (clone $query)->where('status', DataEntryQueueStatus::Todo)->get(),
            'doing' => (clone $query)->where('status', DataEntryQueueStatus::Doing)->get(),
            'submitted' => (clone $query)->where('status', DataEntryQueueStatus::Submitted)->limit(20)->get(),
            'stats' => $this->service->statsForUser($user),
            'shortCodeQuota' => $this->service->shortCodeQuotaSummary(),
        ]);
    }

    public function submitForm(Request $request): View|RedirectResponse
    {
        if ($request->user()->isFieldCollector()) {
            return redirect()
                ->route('sales.register')
                ->with('info', 'Upload all required documents when you register an agent or merchant.');
        }

        $this->authorize('create', DataEntryQueueItem::class);

        $merchants = Merchant::query()
            ->orderByDesc('updated_at')
            ->limit(50)
            ->get(['id', 'application_id', 'registered_trade_name']);

        return view('entry-queue.submit', compact('merchants'));
    }

    public function create(): RedirectResponse
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        return redirect()
            ->route('sales.register')
            ->with('info', 'Documents enter the queue only when sales registers an agent or merchant.');
    }

    public function distribute(): View
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        $officers = $this->service->activeDataEntryOfficers();

        return view('entry-queue.distribute', [
            'pending' => DataEntryQueueItem::query()
                ->registrationSubmissions()
                ->with(['collector', 'merchant', 'salesRegistration'])
                ->where('status', DataEntryQueueStatus::Todo)
                ->whereNull('assigned_to')
                ->orderBy('id')
                ->get(),
            'officers' => $officers,
            'officerTodos' => $officers->mapWithKeys(fn (User $officer) => [
                $officer->id => DataEntryQueueItem::query()
                    ->registrationSubmissions()
                    ->with(['salesRegistration'])
                    ->where('assigned_to', $officer->id)
                    ->where('status', DataEntryQueueStatus::Todo)
                    ->orderBy('id')
                    ->get(),
            ]),
            'shortCodeQuota' => $this->service->shortCodeQuotaSummary(),
        ]);
    }

    public function runDistribute(Request $request): RedirectResponse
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
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Distributed {$result['distributed']} document(s) across {$result['officers']} officer(s).");
    }

    public function assign(Request $request, DataEntryQueueItem $entryQueue): RedirectResponse|JsonResponse
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        $validated = $request->validate([
            'assigned_to' => ['required', 'exists:users,id'],
        ]);

        try {
            $this->service->assignTo($request->user(), $entryQueue, (int) $validated['assigned_to']);
        } catch (\InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Document assigned to data entry officer.']);
        }

        return back()->with('success', 'Document assigned to data entry officer.');
    }

    public function unassign(Request $request, DataEntryQueueItem $entryQueue): RedirectResponse|JsonResponse
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        try {
            $this->service->releaseAssignment($request->user(), $entryQueue);
        } catch (\InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Document returned to collected queue.']);
        }

        return back()->with('success', 'Document returned to collected queue.');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', DataEntryQueueItem::class);

        return redirect()
            ->route('sales.register')
            ->with('info', 'Upload documents by registering an agent or merchant — standalone queue uploads are disabled.');
    }

    public function updateStatus(UpdateDataEntryQueueStatusRequest $request, DataEntryQueueItem $entryQueue): RedirectResponse|JsonResponse
    {
        $this->authorize('updateStatus', $entryQueue);

        $validated = $request->validated();

        try {
            $this->service->transition(
                $entryQueue,
                DataEntryQueueStatus::from($validated['status']),
                $request->user(),
                $validated
            );
        } catch (\InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        $quotaWarning = $this->service->consumeQuotaWarning();
        $warningMessage = $quotaWarning
            ? $this->shortCodeService->lowQuotaWarningMessage($quotaWarning)
            : null;
        $linkedMerchantNotice = $this->service->consumeLinkedMerchantNotice();

        if ($request->expectsJson()) {
            return response()->json(array_filter([
                'message' => 'Status updated.',
                'warning' => $warningMessage,
                'info' => $linkedMerchantNotice,
            ]));
        }

        $redirect = back()->with('success', 'Status updated.');

        if ($warningMessage) {
            $redirect->with('warning', $warningMessage);
        }

        if ($linkedMerchantNotice) {
            $redirect->with('info', $linkedMerchantNotice);
        }

        return $redirect;
    }

    public function download(DataEntryQueueItem $entryQueue): StreamedResponse
    {
        $this->authorize('view', $entryQueue);

        return Storage::disk('public')->download($entryQueue->file_path, $entryQueue->file_name);
    }

    public function form(DataEntryQueueItem $entryQueue): View
    {
        $this->authorize('view', $entryQueue);

        $entryQueue->load(['salesRegistration.documents', 'salesRegistration.queueItem', 'merchant', 'invalidatedBy']);

        return view('entry-queue.form', [
            'entryQueue' => $entryQueue,
            'registration' => $entryQueue->salesRegistration,
        ]);
    }

    public function invalidItems(): View
    {
        $this->authorize('distribute', DataEntryQueueItem::class);

        return view('entry-queue.invalid', [
            'items' => DataEntryQueueItem::query()
                ->registrationSubmissions()
                ->with(['salesRegistration.salesRep', 'invalidatedBy', 'assignee'])
                ->where('status', DataEntryQueueStatus::Invalid)
                ->latest('invalidated_at')
                ->paginate(20),
        ]);
    }

    public function notifySales(Request $request, DataEntryQueueItem $entryQueue): RedirectResponse
    {
        $this->authorize('notifySales', $entryQueue);

        try {
            $this->service->notifySalesOfInvalid($entryQueue, $request->user());
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Sales representative has been notified to correct this registration.');
    }
}
