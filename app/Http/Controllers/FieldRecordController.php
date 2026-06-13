<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Enums\UserRole;
use App\Http\Requests\Record\StoreFieldRecordRequest;
use App\Http\Requests\Record\UpdateFieldRecordRequest;
use App\Http\Requests\Record\VerifyFieldRecordRequest;
use App\Models\FieldRecord;
use App\Repositories\Eloquent\FieldRecordRepository;
use App\Repositories\Eloquent\GeographyRepository;
use App\Services\FieldRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FieldRecordController extends Controller
{
    public function __construct(
        protected FieldRecordRepository $repository,
        protected FieldRecordService $service,
        protected GeographyRepository $geography,
    ) {
        $this->authorizeResource(FieldRecord::class, 'record');
    }

    public function index(Request $request): View
    {
        $filters = $request->only([
            'search', 'status', 'region_id', 'zone_id', 'district_id',
            'collector_id', 'date_from', 'date_to', 'category',
        ]);

        if (auth()->user()->isFieldCollector()) {
            $filters['collector_id'] = auth()->id();
        }

        $records = $this->repository->paginate(15, $filters);

        return view('records.index', [
            'records' => $records,
            'statuses' => RecordStatus::cases(),
            'regions' => $this->geography->allRegions(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('records.create', [
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function store(StoreFieldRecordRequest $request): RedirectResponse
    {
        $this->service->create(
            $request->validated(),
            $request->file('attachments')
        );

        return redirect()->route('records.index')->with('success', 'Record submitted successfully.');
    }

    public function show(FieldRecord $record): View
    {
        $record->load(['collector', 'region', 'zone', 'district', 'kebele', 'attachments', 'verifier']);

        return view('records.show', compact('record'));
    }

    public function edit(FieldRecord $record): View
    {
        return view('records.edit', [
            'record' => $record,
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function update(UpdateFieldRecordRequest $request, FieldRecord $record): RedirectResponse
    {
        $this->service->update(
            $record->id,
            $request->validated(),
            $request->file('attachments')
        );

        return redirect()->route('records.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(FieldRecord $record): RedirectResponse
    {
        $this->service->delete($record->id);

        return redirect()->route('records.index')->with('success', 'Record deleted successfully.');
    }

    public function verify(VerifyFieldRecordRequest $request, FieldRecord $record): RedirectResponse
    {
        if ($request->action === 'approve') {
            $this->service->approve($record->id, auth()->id(), $request->verification_comment);
            $message = 'Record approved successfully.';
        } else {
            $this->service->reject($record->id, auth()->id(), $request->verification_comment);
            $message = 'Record rejected.';
        }

        return redirect()->route('records.show', $record)->with('success', $message);
    }

    public function verificationQueue(Request $request): View
    {
        $this->authorize('access-verification');

        $records = $this->repository->paginate(15, array_merge(
            $request->only(['search', 'region_id', 'district_id']),
            ['status' => RecordStatus::UnderReview->value]
        ));

        return view('records.verification', compact('records'));
    }
}
