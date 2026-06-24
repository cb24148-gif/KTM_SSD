<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $do->do_number }} — Delivery Order</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px; color: #1A1A1A;
            background: #fff;
        }

        /* Screen-only print button */
        .print-bar {
            background: #003087; color: #FFD100; padding: 10px 24px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .print-bar-title { font-size: 14px; font-weight: 700; }
        .print-btn {
            background: #FFD100; color: #003087; border: none; cursor: pointer;
            padding: 8px 22px; border-radius: 6px; font-size: 13.5px; font-weight: 800;
        }
        .back-btn {
            background: transparent; color: #FFD100; border: 1.5px solid #FFD100;
            cursor: pointer; padding: 8px 16px; border-radius: 6px;
            font-size: 13px; font-weight: 700; text-decoration: none;
            display: inline-flex; align-items: center; gap: 6px;
        }

        /* Document area */
        .doc-page {
            max-width: 800px; margin: 28px auto; padding: 48px 56px;
            border: 1px solid #e5e7eb; background: #fff;
        }

        /* Header */
        .doc-header {
            display: flex; justify-content: space-between; align-items: flex-start;
            border-bottom: 3px solid #003087; padding-bottom: 20px; margin-bottom: 24px;
        }
        .doc-org h1 { font-size: 20px; font-weight: 900; color: #003087; letter-spacing: .5px; }
        .doc-org p  { font-size: 11.5px; color: #6b7280; margin-top: 4px; line-height: 1.5; }
        .doc-title-block { text-align: right; }
        .doc-title-block h2 {
            font-size: 22px; font-weight: 900; color: #003087;
            letter-spacing: 1px; text-transform: uppercase;
        }
        .doc-title-block .do-num {
            font-family: 'Courier New', monospace; font-size: 15px; font-weight: 800;
            color: #1A1A1A; margin-top: 6px; background: #f3f4f6;
            padding: 4px 12px; border-radius: 4px; display: inline-block;
        }
        .doc-title-block .doc-date { font-size: 11.5px; color: #6b7280; margin-top: 6px; }

        /* Meta section */
        .meta-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 0;
            border: 1px solid #e5e7eb; border-radius: 4px; margin-bottom: 24px;
        }
        .meta-cell {
            padding: 11px 16px; border-right: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
        }
        .meta-cell:nth-child(2n) { border-right: none; }
        .meta-cell:nth-last-child(-n+2) { border-bottom: none; }
        .meta-label { font-size: 10px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .7px; }
        .meta-value { font-size: 13.5px; font-weight: 700; color: #1A1A1A; margin-top: 3px; }
        .meta-value.mono { font-family: 'Courier New', monospace; color: #003087; }

        /* Parties table */
        .parties-section { margin-bottom: 24px; }
        .section-title {
            font-size: 11px; font-weight: 800; color: #003087;
            text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 1.5px solid #003087; padding-bottom: 6px; margin-bottom: 12px;
        }
        .parties-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .party-card {
            border: 1px solid #e5e7eb; border-radius: 6px; padding: 14px 16px;
        }
        .party-role { font-size: 10px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 6px; }
        .party-name { font-size: 14px; font-weight: 900; color: #1A1A1A; }
        .party-detail { font-size: 12px; color: #6b7280; margin-top: 3px; line-height: 1.5; }

        /* Notes */
        .notes-section { margin-bottom: 24px; }
        .notes-box {
            border: 1px solid #e5e7eb; border-radius: 6px; padding: 14px 16px;
            font-size: 13px; color: #374151; line-height: 1.6; min-height: 60px;
            background: #fafafa;
        }

        /* Signature area */
        .sig-section { margin-top: 36px; }
        .sig-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; margin-top: 16px; }

        .sig-label { font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: .7px; }
        .sig-line { border-bottom: 1.5px solid #374151; margin: 40px 0 8px; }
        .sig-name { font-size: 12.5px; font-weight: 700; color: #1A1A1A; }
        .sig-title { font-size: 11.5px; color: #9ca3af; }

        /* Status badge */
        .status-badge {
            display: inline-block; padding: 4px 14px; border-radius: 20px;
            font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px;
        }
        .status-draft        { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .status-submitted    { background: #eff6ff; color: #003087; border: 1px solid #bfdbfe; }
        .status-under_review { background: #faf5ff; color: #7c3aed; border: 1px solid #e9d5ff; }
        .status-approved     { background: #f0fdf4; color: #059669; border: 1px solid #bbf7d0; }
        .status-rejected     { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

        /* Footer */
        .doc-footer {
            margin-top: 36px; padding-top: 16px; border-top: 1px solid #e5e7eb;
            font-size: 10.5px; color: #9ca3af; text-align: center; line-height: 1.6;
        }

        @media print {
            .print-bar { display: none !important; }
            body { font-size: 12px; }
            .doc-page { margin: 0; border: none; padding: 32px 40px; max-width: 100%; }
            .doc-header { border-bottom: 2px solid #003087; }
        }
    </style>
</head>
<body>

{{-- Screen-only top bar --}}
<div class="print-bar">
    <div class="print-bar-title">
        Delivery Order — {{ $do->do_number }}
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <a href="{{ route('vendor.do.show', $do->do_id) }}" class="back-btn">
            &#8592; Back to DO
        </a>
        <button class="print-btn" onclick="window.print()">
            &#128438; Print / Save PDF
        </button>
    </div>
</div>

<div class="doc-page">

    {{-- Document Header --}}
    <div class="doc-header">
        <div class="doc-org">
            <h1>KERETAPI TANAH MELAYU BERHAD</h1>
            <p>
                Jalan Stesen Sentral 2, KL Sentral<br>
                50470 Kuala Lumpur, Malaysia<br>
                Tel: +603-2267 1200 &nbsp;|&nbsp; www.ktmb.com.my
            </p>
        </div>
        <div class="doc-title-block">
            <h2>Delivery Order</h2>
            <div class="do-num">{{ $do->do_number }}</div>
            <div class="doc-date">
                Printed: {{ now()->format('d M Y, H:i') }}
            </div>
            <div style="margin-top:8px;">
                <span class="status-badge status-{{ $do->status }}">
                    {{ ucfirst(str_replace('_', ' ', $do->status)) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Meta Fields --}}
    <div class="meta-grid">
        <div class="meta-cell">
            <div class="meta-label">DO Number</div>
            <div class="meta-value mono">{{ $do->do_number }}</div>
        </div>
        <div class="meta-cell">
            <div class="meta-label">PO Number</div>
            <div class="meta-value mono">{{ $do->po_number ?? '—' }}</div>
        </div>
        <div class="meta-cell">
            <div class="meta-label">Date Created</div>
            <div class="meta-value">{{ $do->created_at?->format('d M Y') ?? '—' }}</div>
        </div>
        <div class="meta-cell">
            <div class="meta-label">Created By</div>
            <div class="meta-value">{{ $do->created_by ?? '—' }}</div>
        </div>
    </div>

    {{-- Supplier and Receiving Company --}}
    <div class="parties-section">
        <div class="section-title">Parties</div>
        <div class="parties-grid">
            <div class="party-card">
                <div class="party-role">Supplier / Vendor</div>
                <div class="party-name">{{ $vendor?->supplier_name ?? '—' }}</div>
                @if($vendor?->vendor_number)
                    <div class="party-detail">Vendor No.: {{ $vendor->vendor_number }}</div>
                @endif
                @if($vendor?->email)
                    <div class="party-detail">{{ $vendor->email }}</div>
                @endif
                @if($vendor?->phone)
                    <div class="party-detail">{{ $vendor->phone }}</div>
                @endif
            </div>
            <div class="party-card">
                <div class="party-role">Delivering To</div>
                <div class="party-name">Keretapi Tanah Melayu Berhad</div>
                <div class="party-detail">Jalan Stesen Sentral 2, KL Sentral</div>
                <div class="party-detail">50470 Kuala Lumpur, Malaysia</div>
            </div>
        </div>
    </div>

    {{-- Signature Area --}}
    <div class="sig-section">
        <div class="section-title">Authorisation &amp; Acknowledgement</div>
        <div class="sig-grid">
            <div class="sig-box">
                <div class="sig-label">Prepared By (Supplier)</div>
                <div class="sig-line"></div>
                <div class="sig-name">{{ $do->created_by ?? $vendor?->supplier_name }}</div>
                <div class="sig-title">Authorised Supplier Representative</div>
            </div>
            <div class="sig-box">
                <div class="sig-label">Received By (KTMB)</div>
                <div class="sig-line"></div>
                <div class="sig-name">&nbsp;</div>
                <div class="sig-title">Name / Designation / Date</div>
            </div>
        </div>

        {{-- Stamp area --}}
        <div style="margin-top:28px;display:flex;gap:40px;">
            <div style="border:1px dashed #d1d5db;border-radius:6px;width:140px;height:100px;display:flex;align-items:center;justify-content:center;color:#d1d5db;font-size:11.5px;text-align:center;padding:8px;">
                Company Stamp<br>(Supplier)
            </div>
            <div style="border:1px dashed #d1d5db;border-radius:6px;width:140px;height:100px;display:flex;align-items:center;justify-content:center;color:#d1d5db;font-size:11.5px;text-align:center;padding:8px;">
                Company Stamp<br>(KTMB)
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="doc-footer">
        <strong>KTM eDOIS</strong> — Electronic Delivery Order &amp; Invoice System &nbsp;|&nbsp;
        This document was generated from the KTM eDOIS platform. &nbsp;|&nbsp;
        DO: {{ $do->do_number }} &nbsp;|&nbsp; PO: {{ $do->po_number ?? '—' }} &nbsp;|&nbsp;
        Printed: {{ now()->format('d M Y H:i') }}
    </div>

</div>

</body>
</html>
