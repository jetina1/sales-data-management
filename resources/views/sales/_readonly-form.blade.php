@php
    /** @var \App\Models\SalesRegistration $registration */
    $isAgent = $registration->type->value === 'agent';
@endphp

<div class="readonly-form">
    <p class="text-muted small mb-3">
        Read-only registration data — click a field to select, or use <i class="bi bi-clipboard"></i> to copy.
    </p>

    <div class="row g-2">
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Registration Date', 'value' => $registration->registration_date?->format('Y-m-d')])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Sales Name', 'value' => $registration->sales_name])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Sales Phone Number', 'value' => $registration->sales_phone_number])
        </div>

        @if($isAgent)
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Registration Type', 'value' => $registration->registration_scope?->label()])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Parent Short Code', 'value' => $registration->parent_short_code])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'TIN Number', 'value' => $registration->tin_number])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Trade Licence Number', 'value' => $registration->trade_licence_number])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Organization Name', 'value' => $registration->organization_name])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Owner Name', 'value' => $registration->owner_name])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Region', 'value' => $registration->region])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'District', 'value' => $registration->district])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Street', 'value' => $registration->city])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Phone Number', 'value' => $registration->phone_number])
        </div>
        @else
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Agent Short Code', 'value' => $registration->agent_code])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Agent Name', 'value' => $registration->agent_name])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Region', 'value' => $registration->region])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Business Type', 'value' => $registration->business_type?->label()])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Merchant Organization Name', 'value' => $registration->organization_name])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Trade Licence Number', 'value' => $registration->trade_licence_number])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Kebele', 'value' => $registration->kebele])
        </div>
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Merchant Phone Number', 'value' => $registration->phone_number])
        </div>
        @endif

        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Reference Code', 'value' => $registration->reference_code])
        </div>
        @if($registration->queueItem)
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'Queue Reference', 'value' => $registration->queueItem->reference_code])
        </div>
        @endif
        @if($registration->cbe_short_code)
        <div class="col-md-6">
        @include('partials.copy-field', ['label' => 'CBE Short Code (submitted)', 'value' => $registration->cbe_short_code])
        </div>
        @endif
    </div>

    @if($showDocuments ?? true)
        @include('sales._document-preview', ['documents' => $registration->documents])
    @endif
</div>
