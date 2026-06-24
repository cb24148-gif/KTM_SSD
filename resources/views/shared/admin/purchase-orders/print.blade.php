<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order — {{ $po->po_number }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #1a1a1a;
            background: #f0f2f5;
            padding: 24px;
        }
        .po-wrap {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 40px 48px;
        }

        /* Header */
        .po-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #003087; padding-bottom: 20px; margin-bottom: 24px; }
        .po-logo-block { display: flex; flex-direction: column; }
        .po-logo-block img { height: 48px; margin-bottom: 6px; }
        .po-company { font-size: 11px; color: #6b7280; line-height: 1.5; }
        .po-title-block { text-align: right; }
        .po-title { font-size: 26px; font-weight: 900; color: #003087; letter-spacing: .04em; }
        .po-number { font-size: 13px; font-weight: 700; color: #374151; margin-top: 4px; font-family: 'Courier New', monospace; }
        .po-status { display: inline-block; background: #d1fae5; color: #065f46; font-size: 10px; font-weight: 800; padding: 2px 10px; border-radius: 3px; margin-top: 4px; text-transform: uppercase; letter-spacing: .06em; }

        /* Meta grid */
        .po-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 0; border: 1px solid #d1d5db; border-radius: 4px; margin-bottom: 28px; overflow: hidden; }
        .po-meta-cell { padding: 12px 16px; border-right: 1px solid #d1d5db; border-bottom: 1px solid #d1d5db; }
        .po-meta-cell:nth-child(even) { border-right: none; }
        .po-meta-cell:nth-last-child(-n+2) { border-bottom: none; }
        .po-meta-label { font-size: 10px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 3px; }
        .po-meta-value { font-size: 13px; font-weight: 600; color: #111; }
        .po-meta-value.mono { font-family: 'Courier New', monospace; color: #003087; }

        /* Supplier block */
        .po-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px; }
        .po-party { border: 1px solid #e5e7eb; border-radius: 4px; padding: 14px 16px; }
        .po-party-title { font-size: 10px; font-weight: 800; color: #003087; text-transform: uppercase; letter-spacing: .07em; margin-bottom: 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 6px; }
        .po-party-name { font-size: 13px; font-weight: 700; margin-bottom: 2px; }
        .po-party-sub { font-size: 12px; color: #6b7280; line-height: 1.5; }

        /* Items table */
        .items-section-title { font-size: 11px; font-weight: 800; color: #003087; text-transform: uppercase; letter-spacing: .07em; margin-bottom: 8px; }
        table.po-items { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
        table.po-items th { background: #003087; color: #FFD100; font-size: 11px; font-weight: 700; padding: 9px 12px; text-align: left; letter-spacing: .04em; }
        table.po-items th.text-center, table.po-items td.text-center { text-align: center; }
        table.po-items td { padding: 9px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13px; vertical-align: top; }
        table.po-items tr:last-child td { border-bottom: none; }
        table.po-items tr:nth-child(even) td { background: #f9fafb; }
        .item-no { font-family: 'Courier New', monospace; font-weight: 700; color: #374151; font-size: 12px; }

        /* Notes */
        .po-notes { border: 1px solid #e5e7eb; border-radius: 4px; padding: 14px 16px; margin-bottom: 28px; background: #fafafa; }
        .po-notes-title { font-size: 10px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: .07em; margin-bottom: 6px; }
        .po-notes-body { font-size: 12px; color: #374151; white-space: pre-line; }

        /* Footer */
        .po-footer { border-top: 1px solid #e5e7eb; padding-top: 16px; display: flex; justify-content: space-between; align-items: center; }
        .po-footer-left { font-size: 11px; color: #9ca3af; line-height: 1.6; }
        .po-footer-right { font-size: 11px; color: #9ca3af; text-align: right; }

        /* Print button bar */
        .no-print { margin-bottom: 20px; }
        .btn-print { display: inline-flex; align-items: center; gap: 6px; background: #003087; color: #FFD100; border: none; padding: 10px 24px; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-back { display: inline-flex; align-items: center; gap: 6px; background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; padding: 10px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .po-wrap { border: none; padding: 20px; }
            @page { size: A4 portrait; margin: 12mm; }
        }
    </style>
</head>
<body>

<div class="no-print" style="max-width:800px;margin:0 auto 0;">
    <div style="display:flex;align-items:center;gap:12px;">
        <button class="btn-print" onclick="window.print()">&#128438; Print / Save as PDF</button>
        <a href="{{ route('admin.purchase-orders.show', $po->po_id) }}" class="btn-back">&#8592; Back to PO</a>
    </div>
</div>

<div class="po-wrap">

    {{-- Header --}}
    <div class="po-header">
        <div class="po-logo-block">
            <img src="{{ asset('images/ktmb-logo-transparent.png') }}" alt="KTM">
            <div class="po-company">
                KTM Berhad (KTMB)<br>
                Procurement Division<br>
                Malaysia
            </div>
        </div>
        <div class="po-title-block">
            <div class="po-title">PURCHASE ORDER</div>
            <div class="po-number">{{ $po->po_number }}</div>
            <div><span class="po-status">{{ ucfirst($po->status) }}</span></div>
        </div>
    </div>

    {{-- Meta: dates + ref --}}
    <div class="po-meta">
        <div class="po-meta-cell">
            <div class="po-meta-label">PO Number</div>
            <div class="po-meta-value mono">{{ $po->po_number }}</div>
        </div>
        <div class="po-meta-cell">
            <div class="po-meta-label">PO Date</div>
            <div class="po-meta-value">{{ $po->issued_date?->format('d M Y') ?? '—' }}</div>
        </div>
        <div class="po-meta-cell">
            <div class="po-meta-label">KTM Project Reference</div>
            <div class="po-meta-value">{{ $po->ktm_project_ref ?? '—' }}</div>
        </div>
        <div class="po-meta-cell">
            <div class="po-meta-label">Expiry Date</div>
            <div class="po-meta-value">{{ $po->expiry_date?->format('d M Y') ?? 'No expiry' }}</div>
        </div>
        @if($po->amount)
        <div class="po-meta-cell">
            <div class="po-meta-label">Contract Amount</div>
            <div class="po-meta-value">RM {{ number_format($po->amount, 2) }}</div>
        </div>
        @endif
        <div class="po-meta-cell">
            <div class="po-meta-label">Created By</div>
            <div class="po-meta-value">{{ $po->created_by ?? '—' }}</div>
        </div>
    </div>

    {{-- Parties --}}
    <div class="po-parties">
        <div class="po-party">
            <div class="po-party-title">Issued By</div>
            <div class="po-party-name">KTM Berhad (KTMB)</div>
            <div class="po-party-sub">
                Procurement Division<br>
                Malaysia
            </div>
        </div>
        <div class="po-party">
            <div class="po-party-title">Issued To (Vendor)</div>
            @if($vendor)
            <div class="po-party-name">{{ $vendor->supplier_name }}</div>
            <div class="po-party-sub">
                {{ $vendor->vendor_number }}<br>
                @if($vendor->email){{ $vendor->email }}<br>@endif
                @if($vendor->phone){{ $vendor->phone }}@endif
            </div>
            @else
            <div class="po-party-sub">{{ $po->vendor_number ?? '—' }}</div>
            @endif
        </div>
    </div>

    {{-- Description --}}
    @if($po->description)
    <div style="margin-bottom:20px;">
        <div class="po-notes-title">Description / Scope of Work</div>
        <div class="po-notes-body" style="font-size:13px;color:#111;border:1px solid #e5e7eb;border-radius:4px;padding:12px 16px;background:#fafafa;">{{ $po->description }}</div>
    </div>
    @endif

    {{-- Items table --}}
    <div class="items-section-title">Items</div>
    <table class="po-items">
        <thead>
            <tr>
                <th style="width:100px;">Item No.</th>
                <th>Description</th>
                <th class="text-center" style="width:100px;">Quantity</th>
            </tr>
        </thead>
        <tbody>
            @php $poItems = $po->getItemsArray(); @endphp
            @if(!empty($poItems) && ($poItems[0]['description'] ?? '') !== '')
                @foreach($poItems as $item)
                <tr>
                    <td><span class="item-no">{{ $item['item_no'] ?? '-' }}</span></td>
                    <td>{{ $item['description'] ?? '-' }}</td>
                    <td class="text-center fw-bold">{{ $item['quantity'] ?? 1 }}</td>
                </tr>
                @endforeach
            @else
            <tr>
                <td colspan="3" style="text-align:center;color:#9ca3af;padding:20px;">
                    No items specified.
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    {{-- Internal notes (hide on print if sensitive) --}}
    @if($po->notes)
    <div class="po-notes">
        <div class="po-notes-title">Notes</div>
        <div class="po-notes-body">{{ $po->notes }}</div>
    </div>
    @endif

    {{-- Footer --}}
    <div class="po-footer">
        <div class="po-footer-left">
            Generated by KTM eDOIS System<br>
            {{ now()->format('d M Y, H:i') }}
        </div>
        <div class="po-footer-right">
            THIS IS A COMPUTER GENERATED DOCUMENT.<br>
            NO SIGNATURE REQUIRED.
        </div>
    </div>

</div>
</body>
</html>