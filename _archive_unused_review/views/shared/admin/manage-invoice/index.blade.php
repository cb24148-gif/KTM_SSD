@extends('shared.admin.layout')

@section('title', 'Manage Invoice')
@section('page-title', 'Manage Invoice')

@section('breadcrumb')
    <li class="breadcrumb-item active">Manage Invoice</li>
@endsection

@section('content')

{{-- Success flash --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
     role="alert" id="mi-success-alert">
    <i class="bi bi-check-circle-fill flex-shrink-0"></i>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Validation errors --}}
@if($errors->any())
<div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
    <div>
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
</div>
@endif

<form action="{{ route('admin.manage-invoice.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">

        {{-- â”€â”€ Card 1: General Invoice Settings â”€â”€ --}}
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                    <i class="bi bi-receipt text-primary" style="font-size:1rem;"></i>
                    <span style="font-size:.9rem;font-weight:700;">General Invoice Settings</span>
                </div>
                <div class="card-body px-4 py-4">

                    {{-- Invoice Prefix --}}
                    <div class="mb-4">
                        <label for="invoice_prefix" class="form-label fw-semibold mb-1">Invoice Prefix</label>
                        <input type="text"
                               class="form-control @error('invoice_prefix') is-invalid @enderror"
                               id="invoice_prefix"
                               name="invoice_prefix"
                               value="{{ old('invoice_prefix', $settings['invoice_prefix']) }}"
                               maxlength="10"
                               placeholder="e.g. INV"
                               required
                               style="max-width:200px; text-transform:uppercase;">
                        @error('invoice_prefix')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-1">Letters, numbers, and hyphens only. Max 10 characters.</div>
                    </div>

                    {{-- Next Invoice Number --}}
                    <div class="mb-4">
                        <label for="invoice_next_number" class="form-label fw-semibold mb-1">Next Invoice Number</label>
                        <input type="number"
                               class="form-control @error('invoice_next_number') is-invalid @enderror"
                               id="invoice_next_number"
                               name="invoice_next_number"
                               value="{{ old('invoice_next_number', $settings['invoice_next_number']) }}"
                               min="1"
                               step="1"
                               required
                               style="max-width:200px;">
                        @error('invoice_next_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-1">
                            Next invoice will be: <strong>{{ $previewNumber }}</strong>
                        </div>
                    </div>

                    {{-- Reset Yearly --}}
                    <div class="mb-2">
                        <label class="form-label fw-semibold mb-2">Reset Number Each Year</label>
                        <input type="hidden" name="invoice_year_reset" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="invoice_year_reset" value="1"
                                   id="invoiceYearReset"
                                   {{ $settings['invoice_year_reset'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="invoiceYearReset" style="font-size:.875rem;">
                                Include year in invoice number and reset sequence annually
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- â”€â”€ Card 2: Payment Settings â”€â”€ --}}
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                    <i class="bi bi-credit-card text-primary" style="font-size:1rem;"></i>
                    <span style="font-size:.9rem;font-weight:700;">Payment Settings</span>
                </div>
                <div class="card-body px-4 py-4">

                    {{-- Default Payment Terms --}}
                    <div class="mb-4">
                        <label for="invoice_default_payment_terms" class="form-label fw-semibold mb-1">Default Payment Terms</label>
                        <select class="form-select @error('invoice_default_payment_terms') is-invalid @enderror"
                                id="invoice_default_payment_terms"
                                name="invoice_default_payment_terms"
                                style="max-width:260px;">
                            @foreach(['Immediate', '7 Days', '14 Days', '30 Days', '60 Days', '90 Days'] as $term)
                                <option value="{{ $term }}"
                                    {{ old('invoice_default_payment_terms', $settings['invoice_default_payment_terms']) === $term ? 'selected' : '' }}>
                                    {{ $term }}
                                </option>
                            @endforeach
                        </select>
                        @error('invoice_default_payment_terms')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-1">Applied as the default credit zone on new invoices.</div>
                    </div>

                    {{-- Default Due Days --}}
                    <div class="mb-4">
                        <label for="invoice_default_due_days" class="form-label fw-semibold mb-1">Default Due Days</label>
                        <div class="input-group" style="max-width:200px;">
                            <input type="number"
                                   class="form-control @error('invoice_default_due_days') is-invalid @enderror"
                                   id="invoice_default_due_days"
                                   name="invoice_default_due_days"
                                   value="{{ old('invoice_default_due_days', $settings['invoice_default_due_days']) }}"
                                   min="0"
                                   max="365"
                                   step="1"
                                   required>
                            <span class="input-group-text">days</span>
                            @error('invoice_default_due_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text text-muted mt-1">Days from invoice date to payment due date.</div>
                    </div>

                    {{-- Default Currency --}}
                    <div class="mb-2">
                        <label for="invoice_default_currency" class="form-label fw-semibold mb-1">Default Currency</label>
                        <select class="form-select @error('invoice_default_currency') is-invalid @enderror"
                                id="invoice_default_currency"
                                name="invoice_default_currency"
                                style="max-width:260px;">
                            @foreach(['MYR' => 'MYR â€“ Malaysian Ringgit', 'USD' => 'USD â€“ US Dollar', 'SGD' => 'SGD â€“ Singapore Dollar', 'GBP' => 'GBP â€“ British Pound', 'EUR' => 'EUR â€“ Euro'] as $code => $label)
                                <option value="{{ $code }}"
                                    {{ old('invoice_default_currency', $settings['invoice_default_currency']) === $code ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('invoice_default_currency')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-1">Default currency code displayed on invoices.</div>
                    </div>

                </div>
            </div>
        </div>

        {{-- â”€â”€ Card 3: Tax Settings â”€â”€ --}}
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                    <i class="bi bi-percent text-primary" style="font-size:1rem;"></i>
                    <span style="font-size:.9rem;font-weight:700;">Tax Settings</span>
                </div>
                <div class="card-body px-4 py-4">

                    <div class="mb-2">
                        <label for="invoice_tax_rate" class="form-label fw-semibold mb-1">Tax Rate (%)</label>
                        <div class="input-group" style="max-width:200px;">
                            <input type="number"
                                   class="form-control @error('invoice_tax_rate') is-invalid @enderror"
                                   id="invoice_tax_rate"
                                   name="invoice_tax_rate"
                                   value="{{ old('invoice_tax_rate', number_format($settings['invoice_tax_rate'], 2, '.', '')) }}"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   required>
                            <span class="input-group-text">%</span>
                            @error('invoice_tax_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text text-muted mt-1">Applied automatically when calculating a new Invoice.</div>
                    </div>

                </div>
            </div>
        </div>

        {{-- â”€â”€ Card 4: Penalty Settings â”€â”€ --}}
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle text-primary" style="font-size:1rem;"></i>
                    <span style="font-size:.9rem;font-weight:700;">Penalty Settings</span>
                </div>
                <div class="card-body px-4 py-4">

                    <div class="mb-2">
                        <label for="invoice_penalty_rate" class="form-label fw-semibold mb-1">Penalty Rate (%)</label>
                        <div class="input-group" style="max-width:200px;">
                            <input type="number"
                                   class="form-control @error('invoice_penalty_rate') is-invalid @enderror"
                                   id="invoice_penalty_rate"
                                   name="invoice_penalty_rate"
                                   value="{{ old('invoice_penalty_rate', number_format($settings['invoice_penalty_rate'], 2, '.', '')) }}"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   required>
                            <span class="input-group-text">%</span>
                            @error('invoice_penalty_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text text-muted mt-1">Used by Finance when a delivery delay is confirmed.</div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- â”€â”€ Save action â”€â”€ --}}
    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-floppy me-1"></i> Save Changes
        </button>
    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var alert = document.getElementById('mi-success-alert');
    if (alert) {
        setTimeout(function () {
            try {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            } catch (e) {
                alert.style.display = 'none';
            }
        }, 3000);
    }
});
</script>

@endsection
