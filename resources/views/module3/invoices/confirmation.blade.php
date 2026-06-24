@extends('layouts.app')
@section('title', 'Invoice Submitted — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'invoice.create'])
    <div class="v-main conf-main">

        {{-- ── Topbar ──────────────────────────────────────────────────── --}}
        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-receipt-cutoff"></i> Invoice Submitted
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.invoice.index') }}">Invoices</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Confirmation</span>
                </div>
            </div>
            <div class="v-topbar-right">
                <div class="lang-wrap" id="langWrap">
                    <button type="button" class="lang-btn" id="langBtn"
                            onclick="toggleLangMenu(event)" aria-haspopup="true" aria-expanded="false">
                        <i class="bi bi-translate"></i>
                        <span id="langLabel">EN</span>
                        <i class="bi bi-chevron-down lang-caret"></i>
                    </button>
                    <div class="lang-menu" id="langMenu" role="menu">
                        <button type="button" class="lang-item lang-item-active"
                                onclick="setLang('EN', this)" role="menuitem">
                            <i class="bi bi-check2"></i> English
                        </button>
                        <button type="button" class="lang-item"
                                onclick="setLang('BM', this)" role="menuitem">
                            Bahasa Malaysia
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Full-page content area — vertically centered ───────────── --}}
        <div class="v-content conf-content">

            @php
                $do          = $invoice->deliveryOrder;
                $doNumber    = $do?->do_number ?? ('DO #' . $invoice->do_id);
                $submittedAt = $invoice->created_at ?? now();
            @endphp

            <div class="conf-card">

                {{-- Success icon --}}
                <div class="conf-icon-wrap">
                    <div class="conf-icon-ring">
                        <div class="conf-icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                    </div>
                </div>

                {{-- Heading --}}
                <h1 class="conf-title">Submission Confirmation</h1>
                <p class="conf-sub">Your invoice and claim have been successfully submitted to KTM for finance review.</p>

                {{-- Divider --}}
                <div class="conf-divider"></div>

                {{-- Detail rows --}}
                <div class="conf-rows">

                    <div class="conf-row">
                        <span class="conf-row-label">
                            <i class="bi bi-receipt"></i> Claim / Invoice No.
                        </span>
                        <span class="conf-row-value mono">{{ $invoice->invoice_number }}</span>
                    </div>

                    <div class="conf-row">
                        <span class="conf-row-label">
                            <i class="bi bi-file-earmark-check"></i> DO Number
                        </span>
                        <span class="conf-row-value mono">{{ $doNumber }}</span>
                    </div>

                    <div class="conf-row">
                        <span class="conf-row-label">
                            <i class="bi bi-calendar-event"></i> Submission Date
                        </span>
                        <span class="conf-row-value">{{ $submittedAt->format('d M Y, g:i A') }}</span>
                    </div>

                    <div class="conf-row">
                        <span class="conf-row-label">
                            <i class="bi bi-cash-coin"></i> Invoice Total
                        </span>
                        <span class="conf-row-value mono">RM {{ number_format($invoice->total, 2) }}</span>
                    </div>

                    <div class="conf-row conf-row-status">
                        <span class="conf-row-label">
                            <i class="bi bi-activity"></i> Status
                        </span>
                        <span class="conf-status-pill">
                            <i class="bi bi-hourglass-split"></i> Submitted for Finance Review
                        </span>
                    </div>

                </div>

                {{-- Note --}}
                <div class="conf-note">
                    <i class="bi bi-info-circle"></i>
                    The KTM finance team will review your invoice and update the status. You will be able
                    to track progress from the invoice details page.
                </div>

                {{-- Actions --}}
                <div class="conf-actions">
                    <a href="{{ route('vendor.invoice.show', $invoice->invoice_id) }}"
                       class="btn-track">
                        <i class="bi bi-search"></i> Track Claim Status
                    </a>
                    <a href="{{ route('vendor.invoice.index') }}" class="btn-invoices">
                        <i class="bi bi-list-ul"></i> All Invoices
                    </a>
                </div>

            </div>{{-- /conf-card --}}

        </div>{{-- /conf-content --}}
    </div>{{-- /conf-main --}}
</div>{{-- /v-shell --}}

<style>
/* ── Background — KTM train image with overlay ───────────────── */
.conf-main {
    background-image:
        linear-gradient(rgba(0, 30, 80, 0.72), rgba(0, 20, 60, 0.78)),
        url('{{ asset("images/ktm-train.jpg") }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
}

/* ── Topbar — slightly transparent on dark background ──────────── */
.v-topbar {
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    border-bottom: 1px solid rgba(229, 231, 235, 0.7);
}

/* ── Content area — center the card vertically ─────────────────── */
.conf-content {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1;
    min-height: 0;
    padding: 40px 28px;
}

/* ── Confirmation card ──────────────────────────────────────────── */
.conf-card {
    width: 100%;
    max-width: 520px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.28), 0 4px 16px rgba(0, 0, 0, 0.12);
    padding: 44px 42px 40px;
    text-align: center;
    position: relative;
}

/* ── Success icon ───────────────────────────────────────────────── */
.conf-icon-wrap {
    display: flex;
    justify-content: center;
    margin-bottom: 24px;
}
.conf-icon-ring {
    width: 88px; height: 88px;
    border-radius: 50%;
    background: rgba(5, 150, 105, 0.10);
    display: flex; align-items: center; justify-content: center;
    animation: ring-pulse 2.5s ease-in-out infinite;
}
.conf-icon-circle {
    width: 68px; height: 68px;
    border-radius: 50%;
    background: linear-gradient(135deg, #059669, #10b981);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 6px 24px rgba(5, 150, 105, 0.40);
}
.conf-icon-circle i {
    font-size: 34px;
    color: #fff;
    font-weight: 900;
}

@keyframes ring-pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.22); }
    50%       { box-shadow: 0 0 0 10px rgba(5, 150, 105, 0); }
}

/* ── Heading ────────────────────────────────────────────────────── */
.conf-title {
    font-size: 22px;
    font-weight: 800;
    color: #1A1A1A;
    margin: 0 0 10px;
    letter-spacing: -0.02em;
}
.conf-sub {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
    line-height: 1.6;
}

/* ── Divider ────────────────────────────────────────────────────── */
.conf-divider {
    height: 1px;
    background: linear-gradient(to right, transparent, #e5e7eb, transparent);
    margin: 28px 0 24px;
}

/* ── Detail rows ────────────────────────────────────────────────── */
.conf-rows {
    display: flex;
    flex-direction: column;
    gap: 0;
    text-align: left;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 20px;
}
.conf-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 18px;
    border-bottom: 1px solid #f3f4f6;
}
.conf-row:last-child { border-bottom: none; }
.conf-row-status { background: #fff; }

.conf-row-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12.5px;
    font-weight: 700;
    color: #6b7280;
    white-space: nowrap;
    flex-shrink: 0;
}
.conf-row-label i { font-size: 13px; color: #9ca3af; }

.conf-row-value {
    font-size: 13.5px;
    font-weight: 700;
    color: #1A1A1A;
    text-align: right;
}
.conf-row-value.mono {
    font-family: 'Courier New', monospace;
    color: #003087;
}

/* Status pill */
.conf-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fffbeb;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 20px;
    letter-spacing: .02em;
}
.conf-status-pill i { font-size: 12px; }

/* ── Info note ──────────────────────────────────────────────────── */
.conf-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 12.5px;
    color: #1e40af;
    line-height: 1.55;
    text-align: left;
    margin-bottom: 28px;
}
.conf-note i { font-size: 14px; flex-shrink: 0; margin-top: 1px; color: #3b82f6; }

/* ── Action buttons ─────────────────────────────────────────────── */
.conf-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}
.btn-track {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    border-radius: 10px;
    background: #003087;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: background .18s, color .18s, transform .15s;
    box-shadow: 0 4px 14px rgba(0, 48, 135, 0.28);
}
.btn-track:hover {
    background: #FFD100;
    color: #1A1A1A;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(0, 48, 135, 0.22);
}
.btn-invoices {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 12px 22px;
    border-radius: 10px;
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #e5e7eb;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: background .18s;
}
.btn-invoices:hover { background: #e5e7eb; }

/* ── Language dropdown (mirrors Module 2 create page) ───────────── */
.lang-wrap { position: relative; }
.lang-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 13px; border-radius: 8px;
    border: 1.5px solid #e5e7eb; background: #fff; color: #374151;
    font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit;
    transition: border-color .18s, color .18s, background .18s;
    white-space: nowrap; line-height: 1;
}
.lang-btn:hover,
.lang-btn[aria-expanded="true"] { border-color: #003087; color: #003087; background: #eff6ff; }
.lang-caret { font-size: 9px; color: #9ca3af; }
.lang-menu {
    display: none; position: absolute; right: 0; top: calc(100% + 6px);
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 10px; box-shadow: 0 6px 20px rgba(0,0,0,.1);
    min-width: 175px; z-index: 300; overflow: hidden;
}
.lang-menu.open { display: block; }
.lang-item {
    display: flex; align-items: center; gap: 9px;
    width: 100%; padding: 10px 16px;
    border: none; background: none; cursor: pointer; font-family: inherit;
    font-size: 13px; color: #374151; text-align: left; transition: background .15s;
}
.lang-item:hover { background: #f3f4f6; }
.lang-item-active { color: #003087; font-weight: 700; }
.lang-item-active i { color: #003087; font-size: 12px; }
.lang-item:not(.lang-item-active) i { display: none; }

/* ── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 600px) {
    .conf-card { padding: 32px 22px 28px; border-radius: 16px; }
    .conf-title { font-size: 19px; }
    .conf-actions { flex-direction: column; }
    .btn-track, .btn-invoices { justify-content: center; width: 100%; }
    .conf-row { flex-direction: column; align-items: flex-start; gap: 5px; }
    .conf-row-value { text-align: left; }
    .v-topbar-breadcrumb { display: none; }
}
</style>

<script>
function toggleLangMenu(e) {
    e.stopPropagation();
    var menu = document.getElementById('langMenu');
    var btn  = document.getElementById('langBtn');
    var open = menu.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
}

function setLang(code, el) {
    document.getElementById('langLabel').textContent = code;
    document.querySelectorAll('.lang-item').forEach(function(item) {
        item.classList.remove('lang-item-active');
    });
    el.classList.add('lang-item-active');
    document.getElementById('langMenu').classList.remove('open');
    document.getElementById('langBtn').setAttribute('aria-expanded', 'false');
}

document.addEventListener('click', function() {
    var menu = document.getElementById('langMenu');
    var btn  = document.getElementById('langBtn');
    if (menu) menu.classList.remove('open');
    if (btn)  btn.setAttribute('aria-expanded', 'false');
});
</script>
@endsection
