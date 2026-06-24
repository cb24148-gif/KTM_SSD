@extends('shared.admin.layout')

@section('title', 'Tax & Currency')
@section('page-title', 'Tax & Currency')

@section('breadcrumb')
    <li class="breadcrumb-item">Config</li>
    <li class="breadcrumb-item active">Tax & Currency</li>
@endsection

@section('content')

@include('shared.admin.config._subnav', ['active' => 'tax'])

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-percent me-2 text-primary"></i>Tax & Currency Settings
            </div>
            <div class="card-body p-4">

                <form action="{{ route('admin.config.tax.save') }}" method="POST">
                    @csrf

                    <div class="section-heading">Tax Configuration</div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tax Name <span class="text-danger">*</span></label>
                            <input type="text" name="tax_name" class="form-control @error('tax_name') is-invalid @enderror"
                                   value="{{ old('tax_name', $settings->get('tax_name')?->value ?? 'SST') }}"
                                   placeholder="SST, GST, VAT..." maxlength="20" required>
                            @error('tax_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tax Rate (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="tax_rate" class="form-control @error('tax_rate') is-invalid @enderror"
                                       value="{{ old('tax_rate', $settings->get('tax_rate')?->value ?? 6) }}"
                                       min="0" max="100" step="0.01" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('tax_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="form-check form-switch pb-2">
                                <input class="form-check-input" type="checkbox" name="tax_enabled" id="taxEnabled" value="1"
                                       {{ ($settings->get('tax_enabled')?->value ?? '1') === '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="taxEnabled" style="font-size:.82rem;">Enabled</label>
                            </div>
                        </div>
                    </div>

                    <div class="section-heading mt-3">Currency</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Currency Code <span class="text-danger">*</span></label>
                            <input type="text" name="currency_code" class="form-control @error('currency_code') is-invalid @enderror"
                                   value="{{ old('currency_code', $settings->get('currency_code')?->value ?? 'MYR') }}"
                                   placeholder="MYR" maxlength="10" required>
                            @error('currency_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Symbol <span class="text-danger">*</span></label>
                            <input type="text" name="currency_symbol" class="form-control @error('currency_symbol') is-invalid @enderror"
                                   value="{{ old('currency_symbol', $settings->get('currency_symbol')?->value ?? 'RM') }}"
                                   placeholder="RM" maxlength="5" required>
                            @error('currency_symbol')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Symbol Position</label>
                            <select name="currency_position" class="form-select">
                                <option value="before" {{ (old('currency_position', $settings->get('currency_position')?->value ?? 'before') === 'before') ? 'selected' : '' }}>Before amount (RM 100)</option>
                                <option value="after"  {{ (old('currency_position', $settings->get('currency_position')?->value ?? 'before') === 'after')  ? 'selected' : '' }}>After amount (100 RM)</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3 rounded mb-4" style="background:#f0f7ff; border:1px solid #bfdbfe;">
                        <div style="font-size:.78rem; color:#1e40af; font-weight:600; margin-bottom:.35rem;">
                            <i class="bi bi-info-circle me-1"></i>Current Display Example
                        </div>
                        <div style="font-size:1rem; font-weight:700; color:#003087;" id="currencyPreview">RM 1,250.00 + 6% SST</div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Auto-dismiss success flash after 3 s
document.addEventListener('DOMContentLoaded', function () {
    var flash = document.querySelector('.alert-success.alert-dismissible');
    if (flash) {
        setTimeout(function () {
            try { bootstrap.Alert.getOrCreateInstance(flash).close(); }
            catch (e) { flash.style.display = 'none'; }
        }, 3000);
    }
});

function updateCurrencyPreview() {
    const sym  = document.querySelector('[name=currency_symbol]').value || 'RM';
    const code = document.querySelector('[name=currency_code]').value || 'MYR';
    const rate = document.querySelector('[name=tax_rate]').value || '0';
    const name = document.querySelector('[name=tax_name]').value || 'TAX';
    const pos  = document.querySelector('[name=currency_position]').value;
    const amt  = pos === 'before' ? `${sym} 1,250.00` : `1,250.00 ${sym}`;
    document.getElementById('currencyPreview').textContent = `${amt} + ${rate}% ${name}`;
}
document.querySelectorAll('[name=currency_symbol],[name=currency_code],[name=tax_rate],[name=tax_name],[name=currency_position]')
    .forEach(el => el.addEventListener('input', updateCurrencyPreview));
</script>
@endpush
