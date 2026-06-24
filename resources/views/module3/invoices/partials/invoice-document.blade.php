@php
    $isPaid     = in_array($invoice->status, ['paid']);
    $subtotal   = (float)($invoice->subtotal ?? 0);
    $tax        = (float)($invoice->tax      ?? 0);
    $discount   = (float)($invoice->discount ?? 0);
    $total      = (float)($invoice->total    ?? round($subtotal + $tax - $discount, 2));
    $balanceDue = $isPaid ? 0.00 : $total;
    $payments   = $isPaid ? -$total : 0.00;
    $credits    = 0.00;
    $shipping   = 0.00;
    $finCharges = 0.00;

    $do     = $invoice->deliveryOrder ?? null;
    $vendor = $invoice->supplier      ?? null;

    $invoiceDate = \Carbon\Carbon::parse($invoice->issue_date)->format('d-M-Y');
    $dueDate     = \Carbon\Carbon::parse($invoice->issue_date)->addDays(30)->format('d-M-Y');
    $shippedDate = $do?->created_date
                    ? \Carbon\Carbon::parse($do->created_date)->format('d-M-Y')
                    : '';

    // UUID — deterministic from invoice data
    $uuid = strtoupper(substr(md5('KTMB-' . $invoice->invoice_id . $invoice->invoice_number), 0, 22));

    // PO items + saved unit prices
    $poItems         = [];
    $savedUnitPrices = [];
    if ($do?->po_number) {
        $__po = \App\Models\Module2\PurchaseOrder::where('po_number', $do->po_number)->first();
        if ($__po) $poItems = $__po->getItemsArray();
    }
    $savedUnitPrices = $invoice->getUnitPrices();

    // Proof of Delivery link
    $proofUrl = ($do?->do_id)
                ? url('/documents/delivery-order/' . $do->do_id . '/proof')
                : null;

    // Logo
    $logoSrc = $logoSrc ?? asset('images/ktmb-logo-transparent.png');
@endphp

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #fff; }
.inv { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #1a1a1a; width: 100%; }
.inv table { border-collapse: collapse; width: 100%; }
.mono { font-family: 'Courier New', Courier, monospace; }
</style>

<div class="inv">

{{-- ══ INVOICE TITLE ══════════════════════════════════════════════════════════ --}}
<p style="text-align:center; font-size:22pt; font-weight:bold; letter-spacing:2px; margin:0 0 7pt 0;">INVOICE</p>

{{-- ══ COMPANY HEADER ═════════════════════════════════════════════════════════ --}}
<table style="margin-bottom:2pt; border-collapse:collapse;">
    <tr>
        <td style="width:95pt; vertical-align:middle; padding-right:6pt;">
            <img src="{{ $logoSrc }}" alt="KTM" style="width:88pt; height:auto; max-height:52pt; display:block;">
        </td>
        <td style="vertical-align:top; font-size:8.5pt; line-height:1.62;">
            <strong style="font-size:10pt;">Keretapi Tanah Melayu Berhad</strong><br>
            KTMB Headquarters<br>
            Jalan Sultan Hishamuddin<br>
            50621 Kuala Lumpur<br>
            Company Registration No: 199101015631<br>
            SST No : W10-1808-31002103<br>
            Supplier TIN : C4893200000<br>
            Tel : 03-2263 1111<br>
            Web : www.ktmb.com.my
        </td>
        <td style="text-align:right; vertical-align:top; font-size:7.5pt; color:#555; white-space:nowrap;">
            Page 1 of 1
        </td>
    </tr>
</table>

{{-- ══ NOTICE (top, right-aligned) ═══════════════════════════════════════════ --}}
<div style="text-align:right; font-size:7pt; color:#555; margin-bottom:5pt;">
    &nbsp;THIS IS A COMPUTER GENERATED.NO SIGNATURE REQUIRED
</div>

{{-- ══ MAIN INFO TABLE ════════════════════════════════════════════════════════ --}}
<table style="border:1px solid #aaa; margin-bottom:0;">

    {{-- Row 1 : Column headers ------------------------------------------------ --}}
    <tr style="background:#f0f0f0; border-bottom:1px solid #aaa;">
        <td style="width:36%; padding:4pt 8pt; font-weight:bold; font-size:9pt; border-right:1px solid #aaa;">Bill-to</td>
        <td style="width:24%; padding:4pt 8pt; font-weight:bold; font-size:9pt; border-right:1px solid #aaa;">Ship-to</td>
        <td style="width:40%; padding:4pt 8pt;"></td>
    </tr>

    {{-- Row 2 : Bill-to address | Ship-to (empty) | Invoice meta --------------- --}}
    <tr style="border-bottom:1px solid #aaa;">
        {{-- Bill-to --}}
        <td style="vertical-align:top; padding:6pt 8pt; font-size:8.5pt; line-height:1.65; border-right:1px solid #aaa;">
            <strong>{{ $vendor?->supplier_name ?? '—' }}</strong><br>
            @if($vendor?->billing_address)
                {!! nl2br(e($vendor->billing_address)) !!}<br>
            @endif
            @if($vendor?->phone)Tel: {{ $vendor->phone }}<br>@endif
            @if($vendor?->email){{ $vendor->email }}<br>@endif
            @if($vendor?->vendor_number)
            <br><span style="font-size:8pt;">&nbsp;Buyer TIN : {{ $vendor->vendor_number }}</span>
            @endif
        </td>

        {{-- Ship-to : empty per sample --}}
        <td style="vertical-align:top; padding:6pt 8pt; border-right:1px solid #aaa;">&nbsp;</td>

        {{-- Invoice No / Invoice Date / UUID --}}
        <td style="vertical-align:top; padding:6pt 8pt;">
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0; white-space:nowrap; padding-right:10pt;">&nbsp;Invoice No </td>
                    <td style="font-weight:bold; font-size:9pt; text-align:right;">{{ $invoice->invoice_number }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">&nbsp;Invoice Date</td>
                    <td style="font-size:8.5pt; text-align:right;">{{ $invoiceDate }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0; vertical-align:top;">&nbsp;UUID</td>
                    <td style="font-size:7pt; text-align:right; word-break:break-all;" class="mono">{{ $uuid }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0; white-space:nowrap;">&nbsp;Proof Of Delivery</td>
                    <td style="font-size:8pt; text-align:right; padding:1.5pt 0;">
                        @if($proofUrl)
                            <a href="{{ $proofUrl }}" style="color:#1d4ed8; text-decoration:underline;">Proof Of Delivery</a>
                        @else
                            <span style="color:#888;">Not Available</span>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- Row 3 : Customer No / Shipped Date | Financial summary --------------- --}}
    <tr>
        {{-- Customer No + Shipped Date --}}
        <td style="vertical-align:top; padding:5pt 8pt; font-size:8.5pt; border-right:1px solid #aaa;">
            <table style="width:auto; border-collapse:collapse;">
                <tr>
                    <td style="color:#555; padding:1.5pt 0; white-space:nowrap; padding-right:12pt;">&nbsp;Customer No</td>
                    <td style="font-size:8.5pt;">{{ $vendor?->vendor_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="color:#555; padding:1.5pt 0; white-space:nowrap; padding-right:12pt;">&nbsp;Shipped Date</td>
                    <td style="font-size:8.5pt;">{{ $shippedDate }}</td>
                </tr>
            </table>
        </td>

        <td style="vertical-align:top; padding:5pt 8pt; border-right:1px solid #aaa;">&nbsp;</td>

        {{-- Financial summary --}}
        <td style="vertical-align:top; padding:5pt 8pt;">
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Line Total</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Service Tax</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($tax, 2) }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Shipping</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($shipping, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding:2pt 0;">
                        <div style="border-top:1px solid #ccc;"></div>
                    </td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Total</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($total, 2) }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Payments</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($payments, 2) }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Credits</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($credits, 2) }}</td>
                </tr>
                <tr>
                    <td style="color:#555; font-size:8pt; padding:1.5pt 0;">Financial Charges</td>
                    <td style="text-align:right; font-size:8.5pt;" class="mono">{{ number_format($finCharges, 2) }}</td>
                </tr>
            </table>
        </td>
    </tr>

</table>

{{-- ══ PAYMENT TERMS / DUE DATE / BALANCE DUE ════════════════════════════════ --}}
<table style="border:1px solid #aaa; border-top:0; margin-bottom:10pt;">
    <tr>
        <td style="padding:5pt 10pt; font-size:9pt; border-right:1px solid #aaa; white-space:nowrap;">
            <strong>Payment Terms</strong>&nbsp; 30 DAYS
        </td>
        <td style="padding:5pt 14pt; font-size:9pt; border-right:1px solid #aaa; white-space:nowrap;">
            <strong>Due Date</strong>&nbsp; {{ $dueDate }}
        </td>
        <td style="padding:5pt 12pt; text-align:right;">
            <strong style="font-size:10pt;">Balance Due</strong>
            &nbsp;&nbsp;<strong style="font-size:14pt;">RM{{ number_format($balanceDue, 2) }}</strong>
        </td>
    </tr>
</table>

{{-- ══ ITEMS TABLE ════════════════════════════════════════════════════════════ --}}
<table style="margin-bottom:0; font-size:8.5pt;">
    <thead>
        <tr>
            <th style="text-align:left;   padding:4pt 5pt; width:18pt; border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">No.</th>
            <th style="text-align:left;   padding:4pt 5pt; width:46pt; border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">Product</th>
            <th style="text-align:left;   padding:4pt 5pt;             border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">Description</th>
            <th style="text-align:center; padding:4pt 5pt; width:28pt; border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">UOM</th>
            <th style="text-align:right;  padding:4pt 5pt; width:42pt; border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">Quantity</th>
            <th style="text-align:right;  padding:4pt 5pt; width:56pt; border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">Unit Price</th>
            <th style="text-align:right;  padding:4pt 5pt; width:60pt; border-bottom:1px solid #999; font-size:8.5pt; font-weight:bold; color:#1a1a1a;">Amount</th>
        </tr>
    </thead>
    <tbody>
        @if(!empty($poItems))
            @foreach($poItems as $idx => $item)
            @php
                $iQty       = (int)($item['quantity'] ?? 1);
                $iUnitPrice = isset($savedUnitPrices[$idx]) ? (float)$savedUnitPrices[$idx] : 0.00;
                $iAmount    = round($iQty * $iUnitPrice, 2);
            @endphp
            <tr>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top;">{{ $idx + 1 }}</td>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; font-size:8pt; color:#555;">{{ $item['item_no'] ?? '' }}</td>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; font-size:8.5pt; line-height:1.4;">{{ $item['description'] ?? '—' }}</td>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:center; font-size:8pt;"></td>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:right;" class="mono">{{ $iQty }}</td>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:right;" class="mono">{{ number_format($iUnitPrice, 2) }}</td>
                <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:right;" class="mono">{{ number_format($iAmount, 2) }}</td>
            </tr>
            @endforeach
        @else
        <tr>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top;">1</td>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; font-size:8pt; color:#555;"></td>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; font-size:8.5pt; line-height:1.4;">
                {{ $invoice->description ?: ($do?->po_number ? 'Services for PO ' . $do->po_number : 'Delivery Services') }}
            </td>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:center; font-size:8pt;"></td>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:right;" class="mono">1</td>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:right;" class="mono">{{ number_format($subtotal, 2) }}</td>
            <td style="padding:7pt 5pt; border-bottom:1px solid #eee; vertical-align:top; text-align:right;" class="mono">{{ number_format($subtotal, 2) }}</td>
        </tr>
        @endif
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" style="text-align:right; padding:5pt 6pt; color:#555; font-size:8.5pt; border-top:1px solid #bbb;">
                Line Total
            </td>
            <td style="text-align:right; padding:5pt 6pt; font-weight:bold; border-top:1px solid #bbb;" class="mono">
                {{ number_format($subtotal, 2) }}
            </td>
        </tr>
    </tfoot>
</table>

{{-- ══ PAYMENT INFORMATION ════════════════════════════════════════════════════ --}}
<table style="margin-top:14pt; border-collapse:collapse;">
    <tr>
        <td style="vertical-align:top; font-size:8.5pt; line-height:1.8;">
            <strong>Please make payment to :</strong><br>
            <table style="border-collapse:collapse; font-size:8.5pt;">
                <tr>
                    <td style="padding:0; white-space:nowrap;">Account Name</td>
                    <td style="padding:0 4pt;">:</td>
                    <td style="padding:0;">KERETAPI TANAH MELAYU BERHAD</td>
                </tr>
                <tr>
                    <td style="padding:0; white-space:nowrap;">Acc. No</td>
                    <td style="padding:0 4pt;">:</td>
                    <td style="padding:0;">514011336586</td>
                </tr>
                <tr>
                    <td style="padding:0; white-space:nowrap;">Bank Name</td>
                    <td style="padding:0 4pt;">:</td>
                    <td style="padding:0;">Malayan Banking Bhd</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- ══ SALESPERSON ════════════════════════════════════════════════════════════ --}}
<table style="margin-top:10pt; border-collapse:collapse;">
    <tr>
        <td style="font-size:9pt; font-weight:bold;">
            @if($invoice->staff_id && $invoice->staff_id !== 'PENDING')
                Salesperson &nbsp; {{ $invoice->staff_id }}
            @else
                Salesperson
            @endif
        </td>
    </tr>
</table>

{{-- ══ BOTTOM FOOTER ══════════════════════════════════════════════════════════ --}}
<table style="margin-top:30pt; border-top:1px solid #ccc; border-collapse:collapse;">
    <tr>
        <td style="font-size:7.5pt; color:#555; text-align:center; padding-top:5pt; width:85%;">
            THIS IS A COMPUTER GENERATED.NO SIGNATURE REQUIRED
        </td>
        <td style="font-size:7.5pt; color:#555; text-align:right; padding-top:5pt; white-space:nowrap; width:15%;">
            Page 1 of 1
        </td>
    </tr>
</table>

</div>
