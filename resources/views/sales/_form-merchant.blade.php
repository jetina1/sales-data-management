<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Registration Date *</label>
        <input type="date" name="registration_date" class="form-control" value="{{ $field('registration_date', $today) }}" required>
    </div>
    @include('sales._field-sales-rep')
    <div class="col-md-6">
        <label class="form-label">Agent Short Code *</label>
        <input type="text" name="agent_code" class="form-control" value="{{ $field('agent_code', $shortCode) }}" required placeholder="{{ $shortCode }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Agent Name <span class="text-muted">(optional)</span></label>
        <input type="text" name="agent_name" class="form-control" value="{{ $field('agent_name') }}">
    </div>
    @include('sales._field-region')
    <div class="col-md-6">
        <label class="form-label">Business Type *</label>
        <select name="business_type" class="form-select" required>
            <option value="">Please select</option>
            @foreach($businessTypes as $value => $label)
            <option value="{{ $value }}" @selected($field('business_type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Merchant Organization Name *</label>
        <input type="text" name="organization_name" class="form-control" value="{{ $field('organization_name') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Trade Licence Number *</label>
        <input type="text" name="trade_licence_number" class="form-control" value="{{ $field('trade_licence_number') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kebele *</label>
        <input type="text" name="kebele" class="form-control" value="{{ $field('kebele') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Merchant Phone Number *</label>
        <input type="tel" name="phone_number" class="form-control" value="{{ $field('phone_number') }}" required placeholder="0912345678">
    </div>
</div>

@php
    $merchantDocFields = [
        'trade_licence' => ['label' => 'Merchant Trade Licence', 'accept' => 'image/*'],
        'owner_id_image' => ['label' => 'Trade Licence Owner ID', 'accept' => 'image/*'],
        'contract_page1' => ['label' => 'Contract — Page 1', 'accept' => 'image/*,application/pdf', 'help' => 'First page of the contract'],
        'contract_page5' => ['label' => 'Contract — Page 5', 'accept' => 'image/*,application/pdf', 'help' => 'Signature page (page 5)'],
    ];
@endphp

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">Documents</h6>
<div class="row g-3">
    @foreach(['trade_licence', 'owner_id_image'] as $docKey)
    <div class="col-md-6">
        @include('sales._document-upload', [
            'name' => $docKey,
            'label' => $merchantDocFields[$docKey]['label'],
            'accept' => $merchantDocFields[$docKey]['accept'],
            'required' => ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ])
    </div>
    @endforeach
</div>

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">Merchant Contract (5-page PDF — pages 1 & 5)</h6>
<div class="row g-3">
    @foreach(['contract_page1', 'contract_page5'] as $docKey)
    <div class="col-md-6">
        @include('sales._document-upload', [
            'name' => $docKey,
            'label' => $merchantDocFields[$docKey]['label'],
            'accept' => $merchantDocFields[$docKey]['accept'],
            'required' => ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
            'help' => $merchantDocFields[$docKey]['help'] ?? null,
        ])
    </div>
    @endforeach
</div>
