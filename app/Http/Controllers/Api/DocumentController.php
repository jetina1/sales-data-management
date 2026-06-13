<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\StoreDocumentRequest;
use App\Models\Document;
use App\Repositories\Eloquent\DocumentRepository;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentRepository $repository,
        protected DocumentService $service,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $this->repository->paginate(15, $request->only(['search', 'region_id', 'district_id']))
        );
    }

    public function store(StoreDocumentRequest $request): JsonResponse
    {
        $document = $this->service->upload($request->validated(), $request->file('file'));

        return response()->json($document->load(['region', 'district', 'uploader']), 201);
    }

    public function download(Document $document): StreamedResponse
    {
        return Storage::disk('documents')->download($document->file_path, $document->file_name);
    }

    public function destroy(Document $document): JsonResponse
    {
        $this->authorize('delete', $document);
        $this->service->delete($document->id);

        return response()->json(['message' => 'Document deleted']);
    }
}
