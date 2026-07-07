@php
    $m = $merchant ?? null;
    $addr = $m?->address;
    $bank = $m?->bankAccount;
    $op = $m?->operator;
    $oldAddr = old('address', $addr ? $addr->only(['region_id','zone_id','district_id','kebele_id','house_number','landmark']) : []);
    $oldBank = old('bank_account', $bank ? $bank->only(['account_name','account_number','branch_id']) : []);
    $oldOp = old('operator', $op ? $op->only(['full_name','position','national_id_type','id_number','date_of_birth','mobile_number','sex']) : []);
@endphp

<div class="mb-4">
    <h5 class="text-primary border-bottom pb-2">Business Details</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Registered Trade Name *</label>
            <input type="text" name="registered_trade_name" class="form-control" value="{{ old('registered_trade_name', $m?->registered_trade_name ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Business Type *</label>
            <select name="business_type" class="form-select" required>
                <option value="">Select</option>
                @foreach($businessTypes as $type)
                <option value="{{ $type->value }}" @selected(old('business_type', $m?->business_type?->value ?? '') == $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Business Sector</label>
            <select name="business_sector_id" class="form-select">
                <option value="">Select</option>
                @foreach($sectors as $sector)
                <option value="{{ $sector->id }}" @selected(old('business_sector_id', $m?->business_sector_id ?? '') == $sector->id)>{{ $sector->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Trade License Number *</label>
            <input type="text" name="trade_license_number" class="form-control" value="{{ old('trade_license_number', $m?->trade_license_number ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Trade License Expiry *</label>
            <input type="date" name="trade_license_expiry" class="form-control" value="{{ old('trade_license_expiry', $m?->trade_license_expiry?->format('Y-m-d') ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">TIN Number *</label>
            <input type="text" name="tin_number" class="form-control" value="{{ old('tin_number', $m?->tin_number ?? '') }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Mobile (MSISDN) *</label>
            <input type="text" name="msisdn" class="form-control" value="{{ old('msisdn', $m?->msisdn ?? '') }}" placeholder="0911234567" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Alternative Phone</label>
            <input type="text" name="alternative_phone" class="form-control" value="{{ old('alternative_phone', $m?->alternative_phone ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $m?->email ?? '') }}">
        </div>
    </div>
</div>

<div class="mb-4">
    <h5 class="text-primary border-bottom pb-2">Physical Address</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Region *</label>
            <select name="address[region_id]" id="region_id" class="form-select" required>
                <option value="">Select Region</option>
                @foreach($regions as $r)
                <option value="{{ $r->id }}" @selected(($oldAddr['region_id'] ?? '') == $r->id)>{{ $r->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Zone / Sub-City *</label>
            <select name="address[zone_id]" id="zone_id" class="form-select" required>
                <option value="">Select Zone</option>
                @foreach($zones ?? [] as $z)
                <option value="{{ $z->id }}" @selected(($oldAddr['zone_id'] ?? '') == $z->id)>{{ $z->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Woreda *</label>
            <select name="address[district_id]" id="district_id" class="form-select" required>
                <option value="">Select District</option>
                @foreach($districts ?? [] as $d)
                <option value="{{ $d->id }}" @selected(($oldAddr['district_id'] ?? '') == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Kebele *</label>
            <select name="address[kebele_id]" id="kebele_id" class="form-select" required>
                <option value="">Select Kebele</option>
                @foreach($kebeles ?? [] as $k)
                <option value="{{ $k->id }}" @selected(($oldAddr['kebele_id'] ?? '') == $k->id)>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">House Number</label>
            <input type="text" name="address[house_number]" class="form-control" value="{{ $oldAddr['house_number'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Landmark</label>
            <input type="text" name="address[landmark]" class="form-control" value="{{ $oldAddr['landmark'] ?? '' }}">
        </div>
    </div>
</div>

<div class="mb-4">
    <h5 class="text-primary border-bottom pb-2">Bank Account</h5>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Account Name *</label>
            <input type="text" name="bank_account[account_name]" class="form-control" value="{{ $oldBank['account_name'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Account Number *</label>
            <input type="text" name="bank_account[account_number]" class="form-control" value="{{ old('bank_account.account_number', $oldBank['account_number'] ?? '100000000000') }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Branch *</label>
            <select name="bank_account[branch_id]" class="form-select" required>
                <option value="">Select Branch</option>
                @foreach($branches as $branch)
                <option value="{{ $branch->id }}" @selected(($oldBank['branch_id'] ?? '') == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="mb-4">
    <h5 class="text-primary border-bottom pb-2">Authorized Operator</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Full Name *</label>
            <input type="text" name="operator[full_name]" class="form-control" value="{{ $oldOp['full_name'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Position *</label>
            <input type="text" name="operator[position]" class="form-control" value="{{ $oldOp['position'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">ID Type *</label>
            <select name="operator[national_id_type]" class="form-select" required>
                @foreach($idTypes as $idType)
                <option value="{{ $idType->value }}" @selected(($oldOp['national_id_type'] ?? 'kebele_id') == $idType->value)>{{ $idType->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">ID Number *</label>
            <input type="text" name="operator[id_number]" class="form-control" value="{{ $oldOp['id_number'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date of Birth *</label>
            <input type="date" name="operator[date_of_birth]" class="form-control" value="{{ $oldOp['date_of_birth'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Operator Sex *</label>
            <select name="operator[sex]" class="form-select @error('operator.sex') is-invalid @enderror" required>
                <option value="">Select</option>
                @foreach(\App\Enums\Sex::options() as $value => $label)
                <option value="{{ $value }}" @selected(($oldOp['sex'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('operator.sex')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Operator Mobile *</label>
            <input type="text" name="operator[mobile_number]" class="form-control" value="{{ $oldOp['mobile_number'] ?? '' }}" required>
        </div>
    </div>
</div>

<div class="mb-4">
    <h5 class="text-primary border-bottom pb-2">Documents</h5>
    <p class="small text-muted">Upload PDF or image files. Required documents must be provided before submission.</p>
    @if($m && $m->documents->isNotEmpty())
    <ul class="list-group list-group-flush mb-3">
        @foreach($m->documents as $doc)
        <li class="list-group-item px-0 small">{{ $doc->document_type->label() }} — {{ $doc->file_name }}</li>
        @endforeach
    </ul>
    @endif
    <div class="row g-3">
        @foreach(array_merge($mandatoryDocs, $companyDocs, $optionalDocs) as $docType)
        <div class="col-md-6">
            <label class="form-label">{{ $docType->label() }}{{ in_array($docType, $mandatoryDocs, true) ? ' *' : '' }}</label>
            <input type="file" name="documents[{{ $docType->value }}]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        </div>
        @endforeach
    </div>
</div>

<div class="mb-3 form-check">
    <input type="checkbox" name="lawful_business_declared" value="1" class="form-check-input" id="lawful_business_declared" @checked(old('lawful_business_declared', $m?->lawful_business_declared ?? false))>
    <label class="form-check-label" for="lawful_business_declared">I declare this is a lawful business *</label>
</div>
