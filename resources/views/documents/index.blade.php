@extends('layouts.app')
@section('title', 'Documents')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>Documents</h4>
    <a href="{{ route('documents.create') }}" class="btn btn-primary"><i class="bi bi-upload"></i> Upload</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Title</th><th>Region</th><th>District</th><th>Uploaded By</th><th>Size</th><th></th></tr></thead>
            <tbody>
                @forelse($documents as $d)
                <tr>
                    <td>{{ $d->title }}</td>
                    <td>{{ $d->region?->name ?? '-' }}</td>
                    <td>{{ $d->district?->name ?? '-' }}</td>
                    <td>{{ $d->uploader?->name }}</td>
                    <td>{{ number_format($d->file_size / 1024, 1) }} KB</td>
                    <td>
                        <a href="{{ route('documents.download', $d) }}" class="btn btn-sm btn-outline-success">Download</a>
                        @can('delete', $d)
                        <form action="{{ route('documents.destroy', $d) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No documents</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $documents->links() }}</div>
</div>
@endsection
