@extends('shared.admin.layout')

@section('title', 'Invoice Numbering')
@section('page-title', 'Invoice Numbering')

@section('breadcrumb')
    <li class="breadcrumb-item">Config</li>
    <li class="breadcrumb-item active">Invoice Numbers</li>
@endsection

@section('content')

{{-- Config sub-nav --}}
@include('shared.admin.config._subnav', ['active' => 'invoice'])

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-receipt me-2 text-primary"></i>Invoice & DO Numbering Rules
            </div>
            <div class="card-body p-4">

                <form action="{{ route('admin.config.invoice.save') }}" method="POST">
                    @csrf

                    <div class="section-heading">Invoice Numbers</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Invoice Prefix</label>
                            <input type="text" name="invoice_prefix" class="form-control"
                                   value="{{ old('invoice_prefix', $settings->get('invoice_prefix')?->value ?? 'INV') }}"
                                   placeholder="INV" maxlength="20" required>
                            <div class="form-text">Letters only, max 20 chars</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Number Padding</label>
                            <input type="number" name="invoice_padding" class="form-control"
                                   value="{{ old('invoice_padding', $settings->get('invoice_padding')?->value ?? 4) }}"
                                   min="1" max="10" required>
                            <div class="form-text">Zeros padded (4 = 0001)</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Starting Number</label>
                            <input type="number" name="invoice_start" class="form-control"
                                   value="{{ old('invoice_start', $settings->get('invoice_start')?->value ?? 1) }}"
                                   min="1" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="invoice_year_reset" id="yearReset" value="1"
                                   {{ ($settings->get('invoice_year_reset')?->value ?? '1') === '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="yearReset">Reset numbering each year</label>
                        </div>
                        <div class="form-text ms-4">E.g., INV-2025-0001 → INV-2026-0001 on Jan 1</div>
                    </div>

                    <div class="section-heading">Delivery Order Numbers</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">DO Prefix</label>
                            <input type="text" name="do_prefix" class="form-control"
                                   value="{{ old('do_prefix', $settings->get('do_prefix')?->value ?? 'DO') }}"
                                   placeholder="DO" maxlength="20" required>
                        </div>
                        <div class="col-md-8 d-flex align-items-end pb-1">
                            <div class="p-3 rounded w-100" style="background:#f8f9fa; border:1px dashed #d1d5db;">
                                <div style="font-size:.78rem; color:#6b7280; font-weight:600; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem;">Preview</div>
                                <code id="preview" style="font-size:.9rem; color:#003087; font-weight:700;">
                                    DO-{{ date('Y') }}-0001
                                </code>
                            </div>
                        </div>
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
function updatePreview() {
    const prefix = document.querySelector('[name=invoice_prefix]').value || 'INV';
    const pad    = parseInt(document.querySelector('[name=invoice_padding]').value || 4);
    const start  = document.querySelector('[name=invoice_start]').value || '1';
    const yr     = document.getElementById('yearReset').checked;
    const num    = String(start).padStart(pad, '0');
    document.getElementById('preview').textContent = yr
        ? `${prefix}-{{ date('Y') }}-${num}`
        : `${prefix}-${num}`;
}
document.querySelectorAll('[name=invoice_prefix],[name=invoice_padding],[name=invoice_start]')
    .forEach(el => el.addEventListener('input', updatePreview));
document.getElementById('yearReset').addEventListener('change', updatePreview);
updatePreview();
</script>
@endpush
