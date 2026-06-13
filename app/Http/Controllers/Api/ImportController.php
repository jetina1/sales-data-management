<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Import\ImportRecordsRequest;
use App\Models\ImportBatch;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function __construct(protected ImportService $importService) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('bulk-import');

        $batches = ImportBatch::with('user')
            ->when($request->user()->isFieldCollector(), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return response()->json($batches);
    }

    public function store(ImportRecordsRequest $request): JsonResponse
    {
        $file = $request->file('file');

        $batch = $this->importService->importFromFile(
            $file->getRealPath(),
            $file->getClientOriginalExtension(),
            $request->user()->id,
            $request->only(['region_id', 'zone_id', 'district_id'])
        );

        return response()->json([
            'message' => "Import completed: {$batch->success_count} succeeded, {$batch->failed_count} failed, {$batch->duplicate_count} duplicates.",
            'batch' => $batch,
        ]);
    }
}
