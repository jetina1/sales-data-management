@extends('layouts.app')
@section('title', $merchant->registered_trade_name)
@section('content')
<div class="d-flex justify-content-between mb-4">
    <div>
        <h4 class="mb-1">{{ $merchant->registered_trade_name }}</h4>
        <p class="text-muted small font-monospace mb-0">{{ $merchant->application_id }}</p>
    </div>
    <span class="badge {{ $merchant->status->badgeClass() }} fs-6">{{ $merchant->status->label() }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card stat-card mb-3">
            <div class="card-header bg-white"><strong>Business details</strong></div>
            <div class="card-body row g-2">
                <div class="col-md-6"><strong>Type:</strong> {{ $merchant->business_type?->label() }}</div>
                <div class="col-md-6"><strong>TIN:</strong> {{ $merchant->tin_number }}</div>
                <div class="col-md-6"><strong>MSISDN:</strong> {{ $merchant->msisdn }}</div>
                <div class="col-md-6"><strong>License:</strong> {{ $merchant->trade_license_number }}</div>
                <div class="col-md-6"><strong>Sales rep:</strong> {{ $merchant->salesRep?->name }}</div>
            </div>
        </div>
        @if($merchant->address)
        <div class="card stat-card mb-3">
            <div class="card-header bg-white"><strong>Address</strong></div>
            <div class="card-body">
                {{ $merchant->address->region?->name }} / {{ $merchant->address->district?->name }}
            </div>
        </div>
        @endif
        @if($merchant->documents->count())
        <div class="card stat-card mb-3">
            <div class="card-header bg-white"><strong>Documents</strong></div>
            <ul class="list-group list-group-flush">
                @foreach($merchant->documents as $doc)
                <li class="list-group-item">{{ $doc->document_type->label() }} — {{ $doc->file_name }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        @can('verify', $merchant)
        @if(in_array($merchant->status->value, ['submitted','under_review','approved']))
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Verification</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('merchants.verify', $merchant) }}">@csrf
                    @php $checklist = $merchant->verification_checklist ?? $merchant->defaultVerificationChecklist(); @endphp
                    @foreach([
                        'trade_license_valid' => 'Trade license valid',
                        'tin_certificate_verified' => 'TIN verified',
                        'id_verified' => 'ID verified',
                        'passport_photos_attached' => 'Passport photos',
                        'bank_account_verified' => 'Bank account verified',
                    ] as $key => $label)
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="verification_checklist[{{ $key }}]" value="1" id="{{ $key }}" @checked($checklist[$key] ?? false)>
                        <label class="form-check-label" for="{{ $key }}">{{ $label }}</label>
                    </div>
                    @endforeach
                    <textarea name="comment" class="form-control my-2" placeholder="Comment"></textarea>
                    <div class="d-flex flex-wrap gap-2">
                        <button name="action" value="review" class="btn btn-outline-primary btn-sm">Under Review</button>
                        <button name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                        <button name="action" value="return" class="btn btn-warning btn-sm">Return</button>
                        <button name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
        @endcan
    </div>
    <div class="col-lg-4">
        <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">Back</a>
    </div>
</div>
@endsection
