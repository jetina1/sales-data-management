<?php

namespace App\Http\Controllers;

use App\Enums\DataEntryQueueStatus;
use App\Http\Requests\Operator\StoreRegistrationOperatorRequest;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Services\RegistrationOperatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationOperatorController extends Controller
{
    public function __construct(protected RegistrationOperatorService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('manageOperators', SalesRegistration::class);

        $officerId = $request->user()->isDataEntryOfficer() ? $request->user()->id : null;

        $query = SalesRegistration::query()
            ->whereHas('queueItem', function ($q) use ($officerId) {
                $q->where('status', DataEntryQueueStatus::Submitted);
                if ($officerId) {
                    $q->where('assigned_to', $officerId);
                }
            })
            ->with(['queueItem', 'operators'])
            ->withCount('operators')
            ->latest('updated_at');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('organization_name', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%")
                    ->orWhere('agent_name', 'like', "%{$search}%");
            });
        }

        if ($request->query('filter') === 'pending') {
            $query->whereDoesntHave('operators');
        } elseif ($request->query('filter') === 'created') {
            $query->whereHas('operators');
        }

        $submittedBase = SalesRegistration::query()
            ->whereHas('queueItem', function ($q) use ($officerId) {
                $q->where('status', DataEntryQueueStatus::Submitted);
                if ($officerId) {
                    $q->where('assigned_to', $officerId);
                }
            });

        return view('operators.index', [
            'registrations' => $query->paginate(20)->withQueryString(),
            'stats' => [
                'submitted' => (clone $submittedBase)->count(),
                'with_operators' => (clone $submittedBase)->whereHas('operators')->count(),
                'pending_operators' => (clone $submittedBase)->whereDoesntHave('operators')->count(),
                'total_operators' => RegistrationOperator::query()
                    ->when($officerId, fn ($q) => $q->whereHas(
                        'salesRegistration.queueItem',
                        fn ($queue) => $queue
                            ->where('assigned_to', $officerId)
                            ->where('status', DataEntryQueueStatus::Submitted)
                    ))
                    ->count(),
            ],
        ]);
    }

    public function show(SalesRegistration $registration): View
    {
        $this->authorize('viewOperators', $registration);

        $registration->load(['queueItem', 'operators.creator', 'salesRep', 'documents']);

        return view('operators.show', compact('registration'));
    }

    public function store(StoreRegistrationOperatorRequest $request, SalesRegistration $registration): RedirectResponse
    {
        $this->authorize('createOperator', $registration);

        $operator = $this->service->create(
            $registration,
            $request->validated(),
            $request->user(),
        );

        return redirect()
            ->route('operators.show', $registration)
            ->with('success', $registration->type === \App\Enums\RegistrationType::Agent
                ? "Operator created — ID: {$operator->operator_code}, Username: {$operator->username}. Waiting for sales to activate the agent."
                : "Operator created — ID: {$operator->operator_code}, Username: {$operator->username}");
    }

    public function preview(Request $request): JsonResponse
    {
        $this->authorize('manageOperators', SalesRegistration::class);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20'],
        ]);

        return response()->json([
            'operator_code' => $this->service->previewOperatorCode(
                $validated['first_name'],
                $validated['phone_number'],
            ),
            'username' => $this->service->previewUsername($validated['first_name']),
        ]);
    }
}
