@extends('layouts.app')
@section('title', '{{ $invoice->invoice_number }} — Preview')

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'invoice.show'])

    <div class="v-main">
        <div class="v-topbar">
            <div class="v-topbar-title">
                <i class="bi bi-file-earmark-text" style="color:#003087;"></i>
                Invoice Preview — {{ $invoice->invoice_number }}
            </div>
            <div class="v-topbar-breadcrumb">
                <a href="{{ route('vendor.dashboard') }}">Home</a>
                <i class="bi bi-chevron-right" style="font-size:10px;"></i>
                <a href="{{ route('vendor.invoice.index') }}">Invoices</a>
                <i class="bi bi-chevron-right" style="font-size:10px;"></i>
                <a href="{{ route('vendor.invoice.show', $invoice->invoice_id) }}">{{ $invoice->invoice_number }}</a>
                <i class="bi bi-chevron-right" style="font-size:10px;"></i>
                <span>Preview</span>
            </div>
        </div>

        <div class="v-content">

            {{-- ── Action Bar (hidden when printing) ── --}}
            <div class="action-bar no-print">
                <a href="{{ route('vendor.invoice.show', $invoice->invoice_id) }}" class="ab-btn ab-back">
                    <i class="bi bi-arrow-left"></i> Back to Invoice
                </a>
                <div class="ab-right">
                    <button onclick="window.print()" class="ab-btn ab-print">
                        <i class="bi bi-printer"></i> Print Invoice
                    </button>
                    <a href="{{ route('vendor.invoice.pdf', $invoice->invoice_id) }}" class="ab-btn ab-download">
                        <i class="bi bi-file-earmark-pdf"></i> Download PDF
                    </a>
                </div>
            </div>

            {{-- ── A4 Invoice Preview Frame ── --}}
            <div class="a4-frame no-print-border">
                @include('module3.invoices.partials.invoice-document', [
                    'invoice'  => $invoice,
                    'do'       => $do,
                    'vendor'   => $vendor,
                    'dueDate'  => $dueDate,
                    'proofUrl' => $proofUrl,
                    'logoSrc'  => $logoSrc,
                    'items'    => $items ?? collect(),
                ])
            </div>

        </div>
    </div>
</div>

<style>
/* ── Action Bar ── */
.action-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 18px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}
.ab-right { display: flex; gap: 8px; }
.ab-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 18px;
    border-radius: 7px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.18s;
}
.ab-back    { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
.ab-back:hover { background: #e5e7eb; }
.ab-print   { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
.ab-print:hover { background: #dbeafe; }
.ab-download { background: #003087; color: #FFD100; }
.ab-download:hover { background: #002470; color: #FFD100; }

/* ── A4 Preview Frame ── */
.a4-frame {
    background: #fff;
    box-shadow: 0 4px 24px rgba(0,0,0,0.12);
    border-radius: 4px;
    padding: 25mm 20mm 25mm 20mm;
    max-width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
}

/* ── Print Styles ── */
@media print {
    body { background: #fff !important; }
    .no-print { display: none !important; }
    .no-print-border { box-shadow: none !important; border-radius: 0 !important; }
    .v-shell, .v-main { display: block !important; margin: 0 !important; }
    .v-sidebar, .v-topbar { display: none !important; }
    .v-content { padding: 0 !important; }
    .a4-frame {
        padding: 15mm !important;
        box-shadow: none !important;
        max-width: 100% !important;
        min-height: auto !important;
    }
    @page {
        size: A4 portrait;
        margin: 10mm;
    }
}
</style>
@endsection
