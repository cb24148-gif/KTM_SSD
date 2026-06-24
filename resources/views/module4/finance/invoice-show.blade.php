@extends('module4.finance.layout')

@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page-title', 'Invoice Review')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('finance.invoices') }}" class="text-decoration-none">Invoices</a></li>
<li class="breadcrumb-item active">{{ $invoice->invoice_number }}</li>
@endsection

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3 no-print" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex align-items-center justify-content-between mb-3 gap-2 flex-wrap no-print">
    <a href="{{ route('finance.invoices') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Invoices
    </a>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-printer me-1"></i>Print
        </button>
        <a href="{{ route('finance.invoice.pdf', $invoice->invoice_id) }}" class="btn btn-sm btn-primary" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- ── Left: Finance Action + Invoice Document ─────────────────────── --}}
    <div class="col-lg-8 col-xl-9">

        {{-- ── Finance Action Panel ──────────────────────────────────────── --}}
        <div class="card mb-3 no-print" style="border-left:4px solid #1d4ed8;">
            <div class="card-body py-3 px-4">

                {{-- Status header --}}
                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                    <span class="fw-bold me-1" style="font-size:.88rem;">Invoice Status:</span>
                    <span class="badge px-3 py-2
                        @if($invoice->status === 'paid') bg-success
                        @elseif($invoice->status === 'rejected') bg-danger
                        @elseif($invoice->status === 'submitted') bg-secondary
                        @elseif($invoice->status === 'finance_review') bg-warning text-dark
                        @elseif($invoice->status === 'payment_processing') bg-primary
                        @else bg-secondary @endif"
                        style="font-size:.82rem;letter-spacing:.03em;">
                        {{ ucwords(str_replace('_', ' ', $invoice->status)) }}
                    </span>
                    @if($invoice->staff_id && $invoice->staff_id !== 'PENDING')
                    <span class="text-muted ms-auto" style="font-size:.78rem;">
                        <i class="bi bi-person me-1"></i>Reviewed by {{ $invoice->staff_id }}
                    </span>
                    @endif
                </div>

                {{-- Validation errors --}}
                @if($errors->any())
                <div class="alert alert-danger py-2 mb-3" style="font-size:.85rem;">
                    @foreach($errors->all() as $err)
                    <div><i class="bi bi-exclamation-circle me-1"></i>{{ $err }}</div>
                    @endforeach
                </div>
                @endif

                {{-- Existing note / rejection reason --}}
                @if($invoice->status === 'rejected' && $invoice->reason)
                <div class="alert alert-danger py-2 mb-3" style="font-size:.85rem;">
                    <i class="bi bi-x-circle me-1"></i>
                    <strong>Rejection Reason:</strong> {{ $invoice->reason }}
                </div>
                @elseif($invoice->reason)
                <div class="alert alert-light border mb-3 py-2" style="font-size:.83rem;">
                    <i class="bi bi-chat-left-text me-1 text-muted"></i>
                    <strong>Note:</strong> {{ $invoice->reason }}
                </div>
                @endif

                {{-- ── STATUS-BASED ACTION BUTTONS ───────────────────────── --}}

                {{-- SUBMITTED → Start Finance Review --}}
                @if($invoice->status === 'submitted')
                <p class="text-muted mb-3" style="font-size:.83rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    This invoice was submitted by the vendor and is awaiting Finance review.
                    Click below to begin the review process.
                </p>
                <form action="{{ route('finance.invoice.review', $invoice->invoice_id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="finance_review">
                    <input type="hidden" name="discount" value="{{ $invoice->discount ?? 0 }}">
                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-eye me-2"></i>Start Finance Review
                    </button>
                </form>

                {{-- FINANCE_REVIEW → Send to Payment / Reject --}}
                @elseif($invoice->status === 'finance_review')
                <p class="text-muted mb-3" style="font-size:.83rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    Finance review is in progress. Approve to proceed to payment, or reject the invoice.
                </p>

                {{-- Optional discount adjustment (collapsed by default) --}}
                <div class="mb-3">
                    <a href="#adjustDiscount" class="text-muted d-inline-flex align-items-center gap-1"
                       style="font-size:.8rem;cursor:pointer;text-decoration:none;"
                       data-bs-toggle="collapse">
                        <i class="bi bi-sliders"></i> Apply Discount / Penalty (optional)
                    </a>
                    <div class="collapse mt-2" id="adjustDiscount">
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <label style="font-size:.83rem;white-space:nowrap;margin:0;">Discount / Penalty (RM):</label>
                            <input type="number" id="discountInput"
                                   step="0.01" min="0" class="form-control form-control-sm"
                                   style="max-width:140px;"
                                   value="{{ old('discount', $invoice->discount ?? 0) }}"
                                   placeholder="0.00"
                                   oninput="document.getElementById('discountHidden').value=this.value">
                            <span class="text-muted" style="font-size:.78rem;">Leave 0 for no deduction</span>
                        </div>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="d-flex gap-2 flex-wrap align-items-start">
                    <form action="{{ route('finance.invoice.review', $invoice->invoice_id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="payment_processing">
                        <input type="hidden" name="discount" id="discountHidden" value="{{ old('discount', $invoice->discount ?? 0) }}">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-arrow-right-circle me-2"></i>Send to Payment Processing
                        </button>
                    </form>
                    <button type="button" class="btn btn-outline-danger"
                            data-bs-toggle="collapse" data-bs-target="#rejectForm"
                            aria-expanded="{{ $errors->has('reason') ? 'true' : 'false' }}">
                        <i class="bi bi-x-circle me-1"></i>Reject Invoice
                    </button>
                </div>

                {{-- Reject form (auto-opens on reason validation error) --}}
                <div class="collapse mt-3 {{ $errors->has('reason') ? 'show' : '' }}" id="rejectForm">
                    <div class="border border-danger rounded p-3" style="background:#fff5f5;">
                        <p class="fw-semibold text-danger mb-2" style="font-size:.85rem;">
                            <i class="bi bi-exclamation-triangle me-1"></i>Reject this invoice — this cannot be undone.
                        </p>
                        <form action="{{ route('finance.invoice.review', $invoice->invoice_id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="discount" value="{{ $invoice->discount ?? 0 }}">
                            <div class="row g-2 align-items-end">
                                <div class="col">
                                    <label class="form-label mb-1" style="font-size:.83rem;">
                                        Rejection Reason <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="reason"
                                           class="form-control form-control-sm @error('reason') is-invalid @enderror"
                                           placeholder="Enter reason for rejection…"
                                           value="{{ old('reason') }}" required>
                                    @error('reason')
                                    <div class="invalid-feedback" style="font-size:.8rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-danger btn-sm px-3">
                                        <i class="bi bi-x-circle me-1"></i>Confirm Reject
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- PAYMENT_PROCESSING → Mark as Paid / Reject --}}
                @elseif($invoice->status === 'payment_processing')
                <p class="text-muted mb-3" style="font-size:.83rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    Payment is being processed. Mark as paid once the payment has been completed and confirmed.
                </p>
                <div class="d-flex gap-2 flex-wrap align-items-start">
                    <form action="{{ route('finance.invoice.review', $invoice->invoice_id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="paid">
                        <input type="hidden" name="discount" value="{{ $invoice->discount ?? 0 }}">
                        <button type="submit" class="btn btn-success fw-semibold px-4">
                            <i class="bi bi-check-circle me-2"></i>Mark as Paid
                        </button>
                    </form>
                    <button type="button" class="btn btn-outline-danger"
                            data-bs-toggle="collapse" data-bs-target="#rejectForm"
                            aria-expanded="{{ $errors->has('reason') ? 'true' : 'false' }}">
                        <i class="bi bi-x-circle me-1"></i>Reject Invoice
                    </button>
                </div>

                {{-- Reject form (auto-opens on reason validation error) --}}
                <div class="collapse mt-3 {{ $errors->has('reason') ? 'show' : '' }}" id="rejectForm">
                    <div class="border border-danger rounded p-3" style="background:#fff5f5;">
                        <p class="fw-semibold text-danger mb-2" style="font-size:.85rem;">
                            <i class="bi bi-exclamation-triangle me-1"></i>Reject this invoice — this cannot be undone.
                        </p>
                        <form action="{{ route('finance.invoice.review', $invoice->invoice_id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="discount" value="{{ $invoice->discount ?? 0 }}">
                            <div class="row g-2 align-items-end">
                                <div class="col">
                                    <label class="form-label mb-1" style="font-size:.83rem;">
                                        Rejection Reason <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="reason"
                                           class="form-control form-control-sm @error('reason') is-invalid @enderror"
                                           placeholder="Enter reason for rejection…"
                                           value="{{ old('reason') }}" required>
                                    @error('reason')
                                    <div class="invalid-feedback" style="font-size:.8rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-danger btn-sm px-3">
                                        <i class="bi bi-x-circle me-1"></i>Confirm Reject
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- PAID → Read-only --}}
                @elseif($invoice->status === 'paid')
                <div class="alert alert-success mb-0 py-2 d-flex align-items-center gap-2" style="font-size:.85rem;">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span><strong>Invoice Paid.</strong> This invoice has been settled. No further action required.</span>
                </div>

                {{-- REJECTED → Read-only --}}
                @elseif($invoice->status === 'rejected')
                <div class="alert alert-danger mb-0 py-2 d-flex align-items-center gap-2" style="font-size:.85rem;">
                    <i class="bi bi-x-circle-fill fs-5"></i>
                    <span><strong>Invoice Rejected.</strong> This invoice has been rejected and is closed.</span>
                </div>

                @else
                <div class="text-muted" style="font-size:.85rem;">
                    No finance action available for status: <strong>{{ $invoice->status }}</strong>.
                </div>
                @endif

            </div>
        </div>

        {{-- Invoice Document Preview --}}
        <div class="card shadow-sm">
            <div class="card-body p-4 p-lg-5">
                @include('module3.invoices.partials.invoice-document', [
                    'invoice' => $invoice,
                    'logoSrc' => $logoSrc,
                ])
            </div>
        </div>

    </div>

    {{-- ── Right: Summary Sidebar ─────────────────────────────────────── --}}
    <div class="col-lg-4 col-xl-3 no-print">

        <div class="card mb-3">
            <div class="card-header py-2 px-3">
                <i class="bi bi-calculator me-1 text-muted"></i><strong style="font-size:.88rem;">Amount Summary</strong>
            </div>
            <div class="card-body px-3 py-2">
                <table class="table table-sm table-borderless mb-0" style="font-size:.85rem;">
                    <tbody>
                        <tr>
                            <td class="text-muted ps-0">Subtotal</td>
                            <td class="text-end pe-0">RM {{ number_format($invoice->subtotal ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Tax</td>
                            <td class="text-end pe-0">RM {{ number_format($invoice->tax ?? 0, 2) }}</td>
                        </tr>
                        @if(($invoice->discount ?? 0) > 0)
                        <tr>
                            <td class="text-muted ps-0">Discount / Deduction</td>
                            <td class="text-end pe-0 text-danger">− RM {{ number_format($invoice->discount, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td class="fw-bold ps-0 pt-2">Total</td>
                            <td class="fw-bold text-end pe-0 pt-2" style="color:#003087;">RM {{ number_format($invoice->total ?? 0, 2) }}</td>
                        </tr>
                        @if($invoice->status === 'paid')
                        <tr>
                            <td class="text-success ps-0 fw-semibold" colspan="2">
                                <i class="bi bi-check-circle-fill me-1"></i>Payment settled
                            </td>
                        </tr>
                        @else
                        <tr>
                            <td class="fw-bold ps-0">Balance Due</td>
                            <td class="fw-bold text-end pe-0 text-primary">RM {{ number_format($invoice->total ?? 0, 2) }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        @if($vendor)
        <div class="card mb-3">
            <div class="card-header py-2 px-3">
                <i class="bi bi-building me-1 text-muted"></i><strong style="font-size:.88rem;">Supplier</strong>
            </div>
            <div class="card-body px-3 py-2" style="font-size:.85rem;">
                <div class="fw-semibold">{{ $vendor->supplier_name }}</div>
                <div class="text-muted">{{ $vendor->vendor_number }}</div>
                @if($vendor->email)<div class="text-muted">{{ $vendor->email }}</div>@endif
                @if($vendor->phone)<div class="text-muted">{{ $vendor->phone }}</div>@endif
            </div>
        </div>
        @endif

        @if($do)
        <div class="card mb-3">
            <div class="card-header py-2 px-3">
                <i class="bi bi-truck me-1 text-muted"></i><strong style="font-size:.88rem;">Delivery Order</strong>
            </div>
            <div class="card-body px-3 py-2" style="font-size:.85rem;">
                <div><span class="text-muted">DO No:</span> <strong>{{ $do->do_number }}</strong></div>
                <div><span class="text-muted">PO No:</span> {{ $do->po_number ?? '—' }}</div>
                @if($proofUrl)
                <div class="mt-2">
                    <a href="{{ $proofUrl }}" target="_blank"
                       style="color:#1d4ed8;font-weight:600;font-size:.85rem;text-decoration:underline;">
                        <i class="bi bi-file-earmark-check me-1"></i>Proof Of Delivery
                    </a>
                </div>
                @else
                <div class="mt-2 text-muted" style="font-size:.82rem;">
                    <i class="bi bi-file-earmark-x me-1"></i>Proof Of Delivery: Not Available
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($invoice->credit_note)
        <div class="card mb-3">
            <div class="card-header py-2 px-3">
                <i class="bi bi-file-text me-1 text-muted"></i><strong style="font-size:.88rem;">Credit Note</strong>
            </div>
            <div class="card-body px-3 py-2">
                <a href="{{ asset('storage/' . $invoice->credit_note) }}" target="_blank"
                   class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bi bi-download me-1"></i>Download Credit Note
                </a>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header py-2 px-3">
                <i class="bi bi-clock-history me-1 text-muted"></i><strong style="font-size:.88rem;">Timeline</strong>
            </div>
            <div class="card-body px-3 py-2" style="font-size:.83rem;">
                <div class="text-muted">Submitted: {{ $invoice->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                <div class="text-muted">Issue Date: {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}</div>
                <div class="text-muted">Due: {{ \Carbon\Carbon::parse($invoice->issue_date)->addDays(30)->format('d M Y') }}</div>
                @if($invoice->updated_at && $invoice->updated_at->ne($invoice->created_at))
                <div class="text-muted">Last Updated: {{ $invoice->updated_at->format('d M Y, H:i') }}</div>
                @endif
            </div>
        </div>

    </div>
</div>

<style>
@media print {
    .no-print { display:none !important; }
    .col-lg-8 { width:100% !important; max-width:100% !important; flex:0 0 100% !important; }
    .col-lg-4 { display:none !important; }
    .card { border:none !important; box-shadow:none !important; }
    .card-body { padding:0 !important; }
    @page { size:A4 portrait; margin:12mm; }
}
</style>

@endsection
