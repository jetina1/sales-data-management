<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\StoreDocumentRequest;
use App\Models\Document;
use App\Repositories\Eloquent\DocumentRepository;
use App\Repositories\Eloquent\GeographyRepository;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentRepository $repository,
        protected DocumentService $service,
        protected GeographyRepository $geography,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'region_id', 'district_id']);

        // Scoped managers can only see documents from their area
        if (auth()->user()->isAreaScopedManager()) {
            $filters['region_id'] = auth()->user()->region_id;
            $filters['district_id'] = auth()->user()->district_id;
        }

        return view('documents.index', [
            'documents' => $this->repository->paginate(15, $filters),
            'regions' => auth()->user()->isAreaScopedManager()
                ? $this->geography->allRegions()->where('id', auth()->user()->region_id)
                : $this->geography->allRegions(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $regions = $this->geography->allRegions();
        
        // Scoped managers can only upload documents to their area
        if (auth()->user()->isAreaScopedManager()) {
            $regions = $regions->where('id', auth()->user()->region_id);
        }

        return view('documents.create', [
            'regions' => $regions,
        ]);
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $this->service->upload($request->validated(), $request->file('file'));

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }

    public function download(Document $document): StreamedResponse
    {
        return Storage::disk('documents')->download($document->file_path, $document->file_name);
    }

    public function destroy(Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);
        $this->service->delete($document->id);

        return redirect()->route('documents.index')->with('success', 'Document deleted.');
    }
}
