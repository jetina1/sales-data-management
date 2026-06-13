<?php

namespace App\Http\Controllers;

use App\Http\Requests\Import\ImportRecordsRequest;
use App\Repositories\Eloquent\GeographyRepository;
use App\Services\ImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ImportController extends Controller
{
    public function __construct(
        protected ImportService $importService,
        protected GeographyRepository $geography,
    ) {}

    public function index(): View
    {
        $this->authorize('bulk-import');

        return view('imports.index', [
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function store(ImportRecordsRequest $request): RedirectResponse
    {
        $file = $request->file('file');
        $path = $file->store('imports');
        $extension = $file->getClientOriginalExtension();

        $batch = $this->importService->importFromFile(
            storage_path('app/'.$path),
            $extension,
            auth()->id(),
            $request->only(['region_id', 'zone_id', 'district_id'])
        );

        return redirect()->route('imports.index')->with([
            'success' => "Import completed: {$batch->success_count} succeeded, {$batch->failed_count} failed, {$batch->duplicate_count} duplicates.",
            'import_batch' => $batch,
        ]);
    }
}
