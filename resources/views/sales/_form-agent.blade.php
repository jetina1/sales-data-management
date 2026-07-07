<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Registration Date *</label>
        <input type="date" name="registration_date" class="form-control" value="{{ $field('registration_date', $today) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Registration Type *</label>
        <select name="registration_scope" class="form-select @error('registration_scope') is-invalid @enderror" required>
            <option value="">Please select</option>
            @foreach($registrationScopes as $value => $label)
            <option value="{{ $value }}" @selected($field('registration_scope') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('registration_scope')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @include('sales._field-sales-rep')
    <div class="col-md-6">
        <label class="form-label">Parent Short Code *</label>
        <input type="text" name="parent_short_code" class="form-control" value="{{ $field('parent_short_code', $shortCode) }}" required placeholder="{{ $shortCode }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">TIN Number *</label>
        <input type="text" name="tin_number" class="form-control" value="{{ $field('tin_number') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Trade Licence Number *</label>
        <input type="text" name="trade_licence_number" class="form-control" value="{{ $field('trade_licence_number') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Organization Name *</label>
        <input type="text" name="organization_name" class="form-control" value="{{ $field('organization_name') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Owner Name *</label>
        <input type="text" name="owner_name" class="form-control" value="{{ $field('owner_name') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Owner Sex *</label>
        <select name="sex" class="form-select @error('sex') is-invalid @enderror" required>
            <option value="">Please select</option>
            @foreach(\App\Enums\Sex::options() as $value => $label)
            <option value="{{ $value }}" @selected($field('sex') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('sex')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @include('sales._field-region')
    @include('sales._field-district')
    <div class="col-md-6">
        <label class="form-label">Street *</label>
        <input type="text" name="city" class="form-control" value="{{ $field('city') }}" required placeholder="jimma, neqemt">
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone Number *</label>
        <input type="tel" name="phone_number" class="form-control" value="{{ $field('phone_number') }}" required placeholder="0912345678">
    </div>
    <div class="col-md-6">
        <label class="form-label">CBE Account Number *</label>
        <input type="text" name="cbe_account_number" class="form-control @error('cbe_account_number') is-invalid @enderror" value="{{ $field('cbe_account_number', '1000000000000') }}" required placeholder="1000000000000">
        @error('cbe_account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@php
    $agentDocFields = [
        'id_front' => 'ID — Front',
        'id_back' => 'ID — Back',
        'trade_licence_page1' => 'Trade Licence — Page 1',
        'trade_licence_page2' => 'Trade Licence — Page 2',
        'contract_page1' => 'Contract — Page 1',
        'contract_page2' => 'Contract — Page 2',
    ];
    $optionalAgentDocs = ['id_back', 'trade_licence_page2', 'contract_page2'];
@endphp

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">ID (front & back)</h6>
<div class="row g-3">
    @foreach(['id_front', 'id_back'] as $docKey)
    <div class="col-md-6">
        @include('sales._document-upload', [
            'name' => $docKey,
            'label' => $agentDocFields[$docKey],
            'accept' => 'image/*',
            'required' => ! in_array($docKey, $optionalAgentDocs) && ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ])
    </div>
    @endforeach
</div>

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">Trade Licence (page 1 & 2)</h6>
<div class="row g-3">
    @foreach(['trade_licence_page1', 'trade_licence_page2'] as $docKey)
    <div class="col-md-6">
        @include('sales._document-upload', [
            'name' => $docKey,
            'label' => $agentDocFields[$docKey],
            'accept' => 'image/*',
            'required' => ! in_array($docKey, $optionalAgentDocs) && ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ])
    </div>
    @endforeach
</div>

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">Contract (page 1 & 2)</h6>
<div class="row g-3">
    @foreach(['contract_page1', 'contract_page2'] as $docKey)
    <div class="col-md-6">
        @include('sales._document-upload', [
            'name' => $docKey,
            'label' => $agentDocFields[$docKey],
            'accept' => 'image/*,application/pdf',
            'required' => ! in_array($docKey, $optionalAgentDocs) && ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ])
    </div>
    @endforeach
</div>
