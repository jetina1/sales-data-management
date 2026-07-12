<?php

namespace App\Http\Controllers;

use App\Enums\AgentRegistrationScope;
use App\Enums\RegistrationType;
use App\Enums\SalesBusinessType;
use App\Enums\SalesRegistrationStatus;
use App\Http\Requests\Sales\MarkSalesRegistrationInvalidRequest;
use App\Http\Requests\Sales\SaveSalesRegistrationDraftRequest;
use App\Http\Requests\Sales\StoreAgentRegistrationRequest;
use App\Http\Requests\Sales\StoreMerchantRegistrationRequest;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Models\SalesRegistrationDocument;
use App\Services\SalesRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesRegistrationController extends Controller
{
    public function __construct(protected SalesRegistrationService $service) {}

    public function create(Request $request): View
    {
        $this->authorize('create', SalesRegistration::class);

        $user = auth()->user();
        $draft = null;

        if ($request->filled('draft')) {
            $draft = $this->ownedDraftQuery($user)
                ->with('documents')
                ->whereKey($request->integer('draft'))
                ->firstOrFail();

            $this->authorize('update', $draft);
        } elseif ($request->filled('correction')) {
            $draft = SalesRegistration::query()
                ->with('documents')
                ->where('sales_rep_id', $user->id)
                ->where('status', SalesRegistrationStatus::ReturnedForCorrection)
                ->whereKey($request->integer('correction'))
                ->firstOrFail();

            $this->authorize('update', $draft);
        }

        return view('sales.register', $this->registerFormData($user, $draft));
    }

    public function drafts(Request $request): View
    {
        $this->authorize('create', SalesRegistration::class);

        return view('sales.drafts', [
            'drafts' => $this->ownedDraftQuery($request->user())
                ->latest('updated_at')
                ->paginate(20),
        ]);
    }

    public function saveAgentDraft(SaveSalesRegistrationDraftRequest $request): JsonResponse|RedirectResponse
    {
        $registration = $this->persistDraft(
            RegistrationType::Agent,
            $request->validated(),
            $this->agentFilesFromRequest($request),
            $request
        );

        return $this->draftResponse($request, $registration);
    }

    public function saveMerchantDraft(SaveSalesRegistrationDraftRequest $request): JsonResponse|RedirectResponse
    {
        $registration = $this->persistDraft(
            RegistrationType::Merchant,
            $request->validated(),
            $this->merchantFilesFromRequest($request),
            $request
        );

        return $this->draftResponse($request, $registration);
    }

    public function storeAgent(StoreAgentRegistrationRequest $request): RedirectResponse
    {
        $draft = $this->resolveDraftForSubmit($request);

        $registration = $draft
            ? ($draft->isReturnedForCorrection()
                ? $this->service->resubmitCorrection(
                    $draft,
                    $request->safe()->except(array_merge(['draft_id'], array_keys($this->agentFileKeys()))),
                    $this->agentFiles($request),
                    $request->user()
                )
                : $this->service->submitDraft(
                    $draft,
                    $request->safe()->except(array_merge(['draft_id'], array_keys($this->agentFileKeys()))),
                    $this->agentFiles($request),
                    $request->user()
                ))
            : $this->service->create(
                RegistrationType::Agent,
                $request->safe()->except(array_keys($this->agentFileKeys())),
                $this->agentFiles($request),
                $request->user()
            );

        return redirect()->route('sales.register')
            ->with('registration_success', [
                'type' => 'agent',
                'reference' => $registration->reference_code,
            ]);
    }

    public function storeMerchant(StoreMerchantRegistrationRequest $request): RedirectResponse
    {
        $draft = $this->resolveDraftForSubmit($request);

        $registration = $draft
            ? ($draft->isReturnedForCorrection()
                ? $this->service->resubmitCorrection(
                    $draft,
                    $request->safe()->except(array_merge(['draft_id'], array_keys($this->merchantFileKeys()))),
                    $this->merchantFiles($request),
                    $request->user()
                )
                : $this->service->submitDraft(
                    $draft,
                    $request->safe()->except(array_merge(['draft_id'], array_keys($this->merchantFileKeys()))),
                    $this->merchantFiles($request),
                    $request->user()
                ))
            : $this->service->create(
                RegistrationType::Merchant,
                $request->safe()->except(array_keys($this->merchantFileKeys())),
                $this->merchantFiles($request),
                $request->user()
            );

        return redirect()->route('sales.register')
            ->with('registration_success', [
                'type' => 'merchant',
                'reference' => $registration->reference_code,
            ]);
    }

    public function destroy(SalesRegistration $registration): RedirectResponse
    {
        $this->authorize('delete', $registration);

        if ($registration->isDraft()) {
            $this->service->deleteDraft($registration);

            return redirect()->route('sales.registrations.drafts')
                ->with('success', 'Draft deleted.');
        }

        if (auth()->user()->isAdmin()) {
            $this->service->deleteCollectedRegistration($registration);

            return redirect()->route('sales.registrations.index')
                ->with('success', 'Registration deleted.');
        }
        abort(403);

        // fallback return to satisfy static analysis (unreachable because abort() throws)
        return redirect()->route('sales.registrations.index');
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', SalesRegistration::class);

        $filters = $request->only(['search', 'type', 'status', 'sex', 'edited']);

        $query = SalesRegistration::query()
            ->where('status', '!=', SalesRegistrationStatus::Draft)
            ->with('salesRep')
            ->withCount('operators');

        if ($request->filled('search')) {
            $search = '%' . $request->string('search')->trim() . '%';
            $query->where(function ($query) use ($search) {
                $query->where('reference_code', 'like', $search)
                    ->orWhere('organization_name', 'like', $search)
                    ->orWhere('owner_name', 'like', $search)
                    ->orWhere('agent_name', 'like', $search)
                    ->orWhereHas('salesRep', function ($query) use ($search) {
                        $query->where('name', 'like', $search);
                    });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->value());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->value());
        }

        if ($request->filled('sex')) {
            $query->where('sex', $request->string('sex')->value());
        }

        if ($request->filled('edited')) {
            $edited = $request->string('edited')->value();
            if ($edited === 'yes') {
                $query->whereColumn('updated_at', '>', 'created_at');
            } elseif ($edited === 'no') {
                $query->whereColumn('updated_at', '=', 'created_at');
            }
        }

        if ($request->user()->isFieldCollector()) {
            $query->where('sales_rep_id', $request->user()->id);
        } elseif ($request->user()->isAreaScopedManager()) {
            $query
                ->where('type', RegistrationType::Agent)
                ->fromSalesTeamOf($request->user());
        }

        return view('sales.index', [
            'registrations' => $query->latest()->paginate(20)->withQueryString(),
            'isTeamView' => $request->user()->isAreaScopedManager(),
            'filters' => $filters,
        ]);
    }

    public function show(SalesRegistration $registration): View
    {
        $this->authorize('view', $registration);

        $registration->load(['documents', 'salesRep', 'queueItem', 'operators']);

        return view('sales.show', compact('registration'));
    }

    public function edit(SalesRegistration $registration): View
    {
        $this->authorize('update', $registration);

        $registration->load(['documents', 'salesRep', 'queueItem']);

        return view('sales.register', $this->registerFormData(auth()->user(), $registration));
    }

    public function update(Request $request, SalesRegistration $registration): RedirectResponse
    {
        $this->authorize('update', $registration);

        $rules = [
            'registration_date' => ['required', 'date'],
            'sales_name' => ['nullable', 'string', 'max:255'],
            'sales_phone_number' => ['nullable', 'string', 'max:20'],
            'organization_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'parent_short_code' => ['nullable', 'string'],
            'tin_number' => ['nullable', 'string'],
            'trade_licence_number' => ['nullable', 'string'],
            'owner_name' => ['nullable', 'string'],
            'sex' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'agent_code' => ['nullable', 'string'],
            'agent_name' => ['nullable', 'string'],
            'region' => ['nullable', 'string'],
            'district' => ['nullable', 'string'],
            'kebele' => ['nullable', 'string'],
            'business_category' => ['nullable', 'string'],
            'business_type' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ];

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $request, $registration) {
            $registration->update($validated);

            $fileKeys = $registration->type === RegistrationType::Agent
                ? $this->agentFileKeys()
                : $this->merchantFileKeys();

            foreach (array_keys($fileKeys) as $key) {
                $file = $request->file($key);
                if (! $file instanceof \Illuminate\Http\UploadedFile) {
                    continue;
                }

                $path = $file->store("sales-registrations/{$registration->id}", 'public');

                $existing = $registration->documents()->where('document_key', $key)->first();
                if ($existing) {
                    Storage::disk('public')->delete($existing->file_path);
                    $existing->update([
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                    continue;
                }

                $registration->documents()->create([
                    'document_key' => $key,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        });

        return redirect()->route('sales.registrations.show', $registration)->with('success', 'Registration updated.');
    }

    public function activateOperator(SalesRegistration $registration, RegistrationOperator $operator): RedirectResponse
    {
        $this->authorize('activateOperator', [$registration, $operator]);

        $this->service->activateOperator($registration, $operator, auth()->user());

        return redirect()
            ->route('sales.registrations.show', $registration)
            ->with('success', "Operator {$operator->fullName()} activated for this agent.");
    }

    public function markInvalid(
        MarkSalesRegistrationInvalidRequest $request,
        SalesRegistration $registration,
    ): RedirectResponse {
        $this->authorize('markInvalid', $registration);

        $this->service->markInvalidByManager(
            $registration,
            $request->user(),
            $request->validated('invalid_reason'),
        );

        return redirect()
            ->route('sales.registrations.index')
            ->with('success', "{$registration->reference_code} marked invalid. The sales rep has been notified to fix and resubmit.");
    }

    public function downloadDocument(SalesRegistration $registration, SalesRegistrationDocument $document): StreamedResponse
    {
        $this->authorize('view', $registration);

        abort_unless($document->sales_registration_id === $registration->id, 404);

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    /** @return array<string, mixed> */
    protected function registerFormData($user, ?SalesRegistration $draft = null): array
    {
        $old = fn (string $key, mixed $default = '') => old($key, $draft?->{$key} ?? $default);

        return [
            'draft' => $draft,
            'salesName' => $old('sales_name', $user->name),
            'salesPhone' => $old('sales_phone_number', $user->phone ?? ''),
            'shortCode' => config('fdcms.subagent_short_code'),
            'today' => now()->format('Y-m-d'),
            'regions' => config('fdcms.regions', []),
            'districts' => config('fdcms.agent_districts', []),
            'registrationScopes' => AgentRegistrationScope::options(),
            'businessTypes' => SalesBusinessType::options(),
            'activePanel' => old(
                'form_panel',
                $draft?->type === RegistrationType::Merchant ? 'merchant' : 'agent'
            ),
        ];
    }

    /** @param  array<string, mixed>  $data */
    protected function persistDraft(
        RegistrationType $type,
        array $data,
        array $files,
        SaveSalesRegistrationDraftRequest $request,
    ): SalesRegistration {
        $existing = null;

        if (! empty($data['draft_id'])) {
            $existing = $this->ownedEditableQuery($request->user())
                ->whereKey($data['draft_id'])
                ->firstOrFail();
            $this->authorize('update', $existing);
        }

        unset($data['draft_id']);

        return $this->service->saveDraft($type, $data, $files, $request->user(), $existing);
    }

    protected function draftResponse(Request $request, SalesRegistration $registration): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->boolean('autosave')) {
            return response()->json([
                'id' => $registration->id,
                'reference_code' => $registration->reference_code,
                'type' => $registration->type->value,
                'message' => 'Draft saved.',
            ]);
        }

        return redirect()
            ->route('sales.register', ['draft' => $registration->id])
            ->with('success', "Draft saved — {$registration->reference_code}");
    }

    protected function resolveDraftForSubmit(Request $request): ?SalesRegistration
    {
        if (! $request->filled('draft_id')) {
            return null;
        }

        $draft = $this->ownedEditableQuery($request->user())
            ->whereKey($request->integer('draft_id'))
            ->firstOrFail();
        $this->authorize('update', $draft);

        return $draft;
    }

    protected function ownedEditableQuery($user)
    {
        return SalesRegistration::query()
            ->where('sales_rep_id', $user->id)
            ->whereIn('status', [
                SalesRegistrationStatus::Draft,
                SalesRegistrationStatus::ReturnedForCorrection,
            ]);
    }

    protected function ownedDraftQuery($user)
    {
        return SalesRegistration::query()
            ->where('status', SalesRegistrationStatus::Draft)
            ->where('sales_rep_id', $user->id);
    }

    /** @return array<string, string> */
    protected function agentFileKeys(): array
    {
        return [
            'id_front' => 'id_front',
            'id_back' => 'id_back',
            'trade_licence_page1' => 'trade_licence_page1',
            'trade_licence_page2' => 'trade_licence_page2',
            'contract_page1' => 'contract_page1',
            'contract_page2' => 'contract_page2',
        ];
    }

    /** @return array<string, \Illuminate\Http\UploadedFile|null> */
    protected function agentFiles(StoreAgentRegistrationRequest $request): array
    {
        return $this->collectFiles($request, $this->agentFileKeys());
    }

    /** @return array<string, \Illuminate\Http\UploadedFile|null> */
    protected function agentFilesFromRequest(SaveSalesRegistrationDraftRequest $request): array
    {
        return $this->collectFiles($request, $this->agentFileKeys());
    }

    /** @return array<string, string> */
    protected function merchantFileKeys(): array
    {
        return [
            'trade_licence' => 'trade_licence',
            'owner_id_image' => 'owner_id_image',
            'contract_page1' => 'contract_page1',
            'contract_page5' => 'contract_page5',
        ];
    }

    /** @return array<string, \Illuminate\Http\UploadedFile|null> */
    protected function merchantFiles(StoreMerchantRegistrationRequest $request): array
    {
        return $this->collectFiles($request, $this->merchantFileKeys());
    }

    /** @return array<string, \Illuminate\Http\UploadedFile|null> */
    protected function merchantFilesFromRequest(SaveSalesRegistrationDraftRequest $request): array
    {
        return $this->collectFiles($request, $this->merchantFileKeys());
    }

    /** @param  array<string, string>  $keys */
    protected function collectFiles(Request $request, array $keys): array
    {
        $files = [];
        foreach (array_keys($keys) as $key) {
            $files[$key] = $request->file($key);
        }

        return $files;
    }
}
