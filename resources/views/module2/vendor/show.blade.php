@extends('layouts.app')
@section('title', '{{ $do->do_number }} — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'do.show'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-file-text"></i> {{ $do->do_number }}</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.do.index') }}">DO List</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>{{ $do->do_number }}</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            @if(session('success'))
                <div class="flash flash-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash flash-error"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif

            {{-- ── Status banner ─────────────────────────────────────────── --}}
            @php
                $statusConfig = [
                    'draft'        => ['bg' => '#fffbeb', 'border' => '#fde68a', 'accent' => '#b45309', 'text' => '#713f12',  'icon' => 'bi-floppy',            'label' => 'Draft',          'desc' => 'This Delivery Order is saved as a draft. Submit it when you are ready.'],
                    'submitted'    => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'accent' => '#003087', 'text' => '#1e40af',  'icon' => 'bi-send-fill',         'label' => 'Submitted',      'desc' => 'Your Delivery Order has been submitted and is awaiting KTM review.'],
                    'under_review' => ['bg' => '#faf5ff', 'border' => '#e9d5ff', 'accent' => '#7c3aed', 'text' => '#6d28d9',  'icon' => 'bi-search',            'label' => 'Under Review',   'desc' => 'KTM is currently reviewing your Delivery Order documents.'],
                    'approved'     => ['bg' => '#f0fdf4', 'border' => '#bbf7d0', 'accent' => '#059669', 'text' => '#166534',  'icon' => 'bi-check-circle-fill', 'label' => 'Approved',       'desc' => 'Your Delivery Order has been approved by KTM.'],
                    'rejected'     => ['bg' => '#fef2f2', 'border' => '#fecaca', 'accent' => '#dc2626', 'text' => '#991b1b',  'icon' => 'bi-x-circle-fill',     'label' => 'Rejected',       'desc' => 'Your Delivery Order was not approved. Please check the reason below.'],
                ];
                $sc = $statusConfig[$do->status] ?? $statusConfig['submitted'];
            @endphp

            <div class="status-banner"
                 style="background:{{ $sc['bg'] }};border-color:{{ $sc['border'] }};border-left-color:{{ $sc['accent'] }};">
                <i class="bi {{ $sc['icon'] }}" style="color:{{ $sc['accent'] }};font-size:22px;flex-shrink:0;"></i>
                <div style="flex:1;">
                    <strong style="color:{{ $sc['text'] }};font-size:14.5px;">{{ $sc['label'] }}</strong>
                    <p style="color:{{ $sc['text'] }};opacity:0.8;font-size:13px;margin:2px 0 0;">{{ $sc['desc'] }}</p>
                </div>
                @if($do->reason && $do->status === 'rejected')
                    <div class="reject-reason">
                        <small>Reason:</small> {{ $do->reason }}
                    </div>
                @endif
            </div>

            <div class="detail-layout">

                {{-- ── Left: Details ────────────────────────────────────────── --}}
                <div class="detail-main">

                    {{-- DO Info Card --}}
                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-file-earmark-text"></i> Delivery Order Details
                        </div>
                        <div class="detail-grid">
                            <div class="dg-field">
                                <label>DO Number</label>
                                <div class="dg-value mono">{{ $do->do_number }}</div>
                            </div>
                            <div class="dg-field">
                                <label>PO Number / Reference</label>
                                <div class="dg-value mono">{{ $do->po_number }}</div>
                            </div>
                            <div class="dg-field">
                                <label>Submitted On</label>
                                <div class="dg-value">{{ $do->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                            </div>
                            <div class="dg-field">
                                <label>Submitted By</label>
                                <div class="dg-value">{{ $do->created_by }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Documents Card --}}
                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-files"></i> Attached Documents
                        </div>
                        <div class="docs-body">

                            {{-- DO Document --}}
                            <div class="doc-row">
                                <div class="doc-icon do-icon"><i class="bi bi-file-earmark-arrow-up"></i></div>
                                <div class="doc-info">
                                    <div class="doc-title">DO Document</div>
                                    <div class="doc-sub">Official Delivery Order document</div>
                                </div>
                                @if($do->do_link)
                                    <a href="{{ asset('storage/' . $do->do_link) }}"
                                       target="_blank" class="doc-btn view-doc">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                @else
                                    <span class="doc-missing"><i class="bi bi-dash-circle"></i> Not uploaded</span>
                                @endif
                            </div>

                            {{-- Proof of Delivery --}}
                            <div class="doc-row">
                                <div class="doc-icon proof-icon"><i class="bi bi-paperclip"></i></div>
                                <div class="doc-info">
                                    <div class="doc-title">Proof of Delivery</div>
                                    <div class="doc-sub">Delivery slip, signed receipt, or photo</div>
                                </div>
                                @if($do->proof_link)
                                    <a href="{{ asset('storage/' . $do->proof_link) }}"
                                       target="_blank" class="doc-btn view-proof">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                @else
                                    <span class="doc-missing"><i class="bi bi-dash-circle"></i> Not uploaded</span>
                                @endif
                            </div>

                        </div>
                    </div>

                </div>

                {{-- ── Right: Timeline + vendor ─────────────────────────────── --}}
                <div class="detail-aside">

                    {{-- Vendor info --}}
                    @if($vendor)
                        <div class="aside-card">
                            <div class="aside-header"><i class="bi bi-building"></i> Vendor</div>
                            <div class="aside-body">
                                <div class="aside-row">
                                    <span>Company</span>
                                    <strong>{{ $vendor->supplier_name }}</strong>
                                </div>
                                <div class="aside-row">
                                    <span>Vendor No.</span>
                                    <strong class="mono">{{ $vendor->vendor_number }}</strong>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    <div class="aside-card" style="margin-top:0;">
                        <div class="aside-header"><i class="bi bi-lightning-fill"></i> Actions</div>
                        <div class="aside-body" style="display:flex;flex-direction:column;gap:8px;padding:14px 16px;">
                            @if(in_array($do->status, ['draft','rejected']))
                                <a href="{{ route('vendor.do.submit', $do->do_id) }}" class="do-action-btn do-action-submit">
                                    <i class="bi bi-send-fill"></i> Submit DO
                                </a>
                            @endif
                            <a href="{{ route('vendor.do.print', $do->do_id) }}" target="_blank" class="do-action-btn do-action-print">
                                <i class="bi bi-printer-fill"></i> Print DO
                            </a>
                            @if($do->status === 'approved')
                                <a href="{{ route('vendor.invoice.create', ['do_id' => $do->do_id]) }}" class="do-action-btn do-action-invoice">
                                    <i class="bi bi-receipt"></i> Create Invoice
                                </a>
                            @endif
                            <a href="{{ route('vendor.do.index') }}" class="btn-back-list" style="margin-top:4px;">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ── DO Workflow ─────────────────────────────────────────────── --}}
            @php
                $wfOrder = ['draft' => 0, 'submitted' => 1, 'under_review' => 2, 'approved' => 3, 'rejected' => 3];
                $wfCur   = $wfOrder[$do->status] ?? 0;
                $wfIsApp = $do->status === 'approved';
                $wfIsRej = $do->status === 'rejected';
                $wfC0    = ($wfCur > 0) ? 'wf-done' : 'wf-current';
                $wfC1    = ($wfCur > 1) ? 'wf-done' : (($wfCur === 1) ? 'wf-current' : '');
                $wfC2    = ($wfCur > 2) ? 'wf-done' : (($wfCur === 2) ? 'wf-current' : '');
                $wfC3    = $wfIsApp ? 'wf-approved' : ($wfIsRej ? 'wf-rejected' : (($wfCur === 3) ? 'wf-current' : ''));
                $wfI0    = ($wfC0 === 'wf-done') ? 'bi-check-lg' : 'bi-floppy';
                $wfI1    = ($wfC1 === 'wf-done') ? 'bi-check-lg' : 'bi-send';
                $wfI2    = ($wfC2 === 'wf-done') ? 'bi-check-lg' : 'bi-search';
                $wfI3    = $wfIsApp ? 'bi-check-circle-fill' : ($wfIsRej ? 'bi-x-circle-fill' : 'bi-check-circle');
                $wfL01   = ($wfCur > 0) ? 'wf-done' : '';
                $wfL12   = ($wfCur > 1) ? 'wf-done' : '';
                $wfL23   = ($wfCur > 2) ? 'wf-done' : '';
            @endphp
            <div class="do-workflow-section">
                <div class="wf-section-header">
                    <i class="bi bi-diagram-3"></i>
                    <span>DO Workflow</span>
                    <span class="wf-section-note">Current status: <strong>{{ $sc['label'] }}</strong></span>
                </div>
                <div class="wf-do-info">
                    <span class="wf-info-chip"><i class="bi bi-hash"></i> {{ $do->do_number }}</span>
                    <span class="wf-info-chip"><i class="bi bi-file-earmark-text"></i> PO: {{ $do->po_number }}</span>
                </div>
                <div class="do-workflow-track">
                    <div class="wf-step {{ $wfC0 }}">
                        <div class="wf-dot"><i class="bi {{ $wfI0 }}"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Draft</div>
                            <div class="wf-desc">DO saved, not yet submitted</div>
                        </div>
                    </div>
                    <div class="wf-connector {{ $wfL01 }}"></div>
                    <div class="wf-step {{ $wfC1 }}">
                        <div class="wf-dot"><i class="bi {{ $wfI1 }}"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Submitted</div>
                            <div class="wf-desc">Sent to KTM for review</div>
                        </div>
                    </div>
                    <div class="wf-connector {{ $wfL12 }}"></div>
                    <div class="wf-step {{ $wfC2 }}">
                        <div class="wf-dot"><i class="bi {{ $wfI2 }}"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Under Review</div>
                            <div class="wf-desc">KTM reviewing documents</div>
                        </div>
                    </div>
                    <div class="wf-connector {{ $wfL23 }}"></div>
                    <div class="wf-step {{ $wfC3 }}">
                        <div class="wf-dot"><i class="bi {{ $wfI3 }}"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">{{ $wfIsRej ? 'Rejected' : 'Approved' }}</div>
                            <div class="wf-desc">{{ $wfIsRej ? 'KTM did not approve this DO' : 'Final decision by KTM' }}</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.flash {
    display: flex; align-items: center; gap: 10px;
    padding: 13px 18px; border-radius: 9px; margin-bottom: 20px;
    font-size: 13.5px; font-weight: 600;
}
.flash-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.flash-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

.status-banner {
    display: flex; align-items: flex-start; gap: 14px;
    border: 1px solid; border-left: 4px solid;
    border-radius: 10px; padding: 16px 20px;
    margin-bottom: 24px; flex-wrap: wrap;
}
.reject-reason {
    font-size: 12.5px; opacity: 0.85; border-left: 2px solid currentColor;
    padding-left: 10px; flex-shrink: 0; max-width: 240px;
}

/* Layout */
.detail-layout {
    display: grid; grid-template-columns: 1fr 280px;
    gap: 20px; align-items: flex-start;
}
.detail-card, .aside-card {
    background: #fff; border-radius: 12px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
    overflow: hidden; margin-bottom: 16px;
}
.detail-card-header, .aside-header {
    display: flex; align-items: center; gap: 8px;
    padding: 14px 20px; border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px; font-weight: 700; color: #1A1A1A;
    background: #fafafa;
}
.detail-card-header i, .aside-header i { color: #003087; font-size: 16px; }

/* Detail grid */
.detail-grid {
    padding: 20px 22px;
    display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px;
}
.dg-field { display: flex; flex-direction: column; gap: 4px; }
.dg-field.full-span { grid-column: 1 / -1; }
.dg-field label {
    font-size: 11px; font-weight: 700; color: #9ca3af;
    text-transform: uppercase; letter-spacing: .6px;
}
.dg-value { font-size: 14px; color: #1A1A1A; font-weight: 500; line-height: 1.5; }
.dg-value.mono { font-family: 'Courier New', monospace; font-weight: 700; color: #003087; }

/* Documents */
.docs-body { padding: 6px 0; }
.doc-row {
    display: flex; align-items: center; gap: 14px;
    padding: 14px 22px; border-bottom: 1px solid #f3f4f6;
}
.doc-row:last-child { border-bottom: none; }
.doc-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.po-icon    { background: #faf5ff; color: #7c3aed; }
.do-icon    { background: #eff6ff; color: #003087; }
.proof-icon { background: #f0fdf4; color: #059669; }
.doc-info { flex: 1; }
.doc-title { font-size: 13.5px; font-weight: 700; color: #1A1A1A; }
.doc-sub   { font-size: 11.5px; color: #9ca3af; margin-top: 2px; }
.doc-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 14px; border-radius: 7px;
    font-size: 12.5px; font-weight: 700;
    text-decoration: none; transition: all .15s;
}
.view-po    { background: #faf5ff; color: #7c3aed; }
.view-po:hover  { background: #7c3aed; color: #fff; }
.view-doc   { background: #eff6ff; color: #003087; }
.view-doc:hover { background: #003087; color: #fff; }
.view-proof { background: #f0fdf4; color: #059669; }
.view-proof:hover { background: #059669; color: #fff; }
.doc-missing { display: flex; align-items: center; gap: 5px; font-size: 12px; color: #d1d5db; font-weight: 600; }

/* ── DO Workflow horizontal section ──────────────────────────────── */
.do-workflow-section {
    background: #fff; border: 1px solid #e5e7eb; border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04); margin-top: 20px; overflow: hidden;
}
.wf-section-header {
    display: flex; align-items: center; gap: 8px; padding: 13px 20px;
    border-bottom: 1px solid #f3f4f6; background: #fafafa;
    font-size: 13.5px; font-weight: 700; color: #1A1A1A; flex-wrap: wrap;
}
.wf-section-header > i { color: #003087; font-size: 16px; flex-shrink: 0; }
.wf-section-note { font-size: 12px; color: #6b7280; font-weight: 400; margin-left: auto; }
.wf-do-info {
    display: flex; flex-wrap: wrap; gap: 8px; padding: 10px 20px;
    border-bottom: 1px solid #f3f4f6; background: #fafafa;
}
.wf-info-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 11px; border-radius: 20px;
    background: #f3f4f6; border: 1px solid #e5e7eb;
    font-size: 12px; color: #374151; font-weight: 600;
}
.wf-info-chip > i { color: #6b7280; font-size: 11px; }
.do-workflow-track {
    display: flex; align-items: flex-start; padding: 28px 32px 24px;
}
.wf-step {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; text-align: center; min-width: 0;
}
.wf-dot {
    width: 44px; height: 44px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; margin-bottom: 10px; flex-shrink: 0;
    background: #f3f4f6; color: #9ca3af; border: 2px dashed #e5e7eb;
    transition: background .2s, box-shadow .2s;
}
.wf-step-body { display: flex; flex-direction: column; gap: 3px; }
.wf-label { font-size: 12.5px; font-weight: 700; color: #9ca3af; line-height: 1.3; padding: 0 4px; }
.wf-desc  { font-size: 11px; color: #b5bec9; line-height: 1.4; max-width: 100px; padding: 0 4px; }
.wf-connector {
    flex-shrink: 0; width: 40px; min-width: 12px; height: 2px;
    background: #e5e7eb; align-self: flex-start; margin-top: 22px;
}
.wf-step.wf-done .wf-dot      { background: #003087; color: #FFD100; border: none; }
.wf-step.wf-done .wf-label    { color: #003087; }
.wf-step.wf-done .wf-desc     { color: #374151; }
.wf-step.wf-current .wf-dot   { background: #FFD100; color: #1A1A1A; border: none; box-shadow: 0 0 0 4px rgba(255,209,0,.25); }
.wf-step.wf-current .wf-label { color: #1A1A1A; font-weight: 800; }
.wf-step.wf-current .wf-desc  { color: #374151; }
.wf-step.wf-approved .wf-dot      { background: #059669; color: #fff; border: none; }
.wf-step.wf-approved .wf-label    { color: #059669; font-weight: 800; }
.wf-step.wf-approved .wf-desc     { color: #374151; }
.wf-step.wf-rejected .wf-dot      { background: #dc2626; color: #fff; border: none; }
.wf-step.wf-rejected .wf-label    { color: #dc2626; font-weight: 800; }
.wf-step.wf-rejected .wf-desc     { color: #374151; }
.wf-connector.wf-done { background: #003087; }
@media (max-width: 700px) {
    .do-workflow-track { flex-direction: column; padding: 18px 20px; }
    .wf-step {
        flex-direction: row; text-align: left;
        align-items: flex-start; gap: 14px; flex: none; width: 100%;
    }
    .wf-dot { margin-bottom: 0; flex-shrink: 0; }
    .wf-step-body { padding-top: 10px; }
    .wf-desc { max-width: none; }
    .wf-connector {
        width: 2px; height: 20px; min-width: 0;
        margin-top: 0; margin-left: 21px; align-self: auto;
    }
    .wf-section-note { display: none; }
}

/* Aside */
.aside-body { padding: 14px 16px; }
.aside-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 7px 0; border-bottom: 1px solid #f3f4f6;
    font-size: 12.5px;
}
.aside-row:last-child { border-bottom: none; }
.aside-row span { color: #6b7280; }
.aside-row strong { color: #1A1A1A; font-weight: 600; text-align: right; max-width: 60%; }
.aside-row strong.mono { font-family: 'Courier New', monospace; }

.btn-back-list {
    display: flex; align-items: center; gap: 7px;
    padding: 10px 18px; border-radius: 8px;
    background: #f3f4f6; color: #374151;
    border: 1px solid #e5e7eb; text-decoration: none;
    font-size: 13.5px; font-weight: 700;
    transition: all .18s;
}
.btn-back-list:hover { background: #e5e7eb; }

.do-action-btn {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 16px; border-radius: 8px;
    font-size: 13px; font-weight: 700; text-decoration: none;
    transition: all .15s; border: 1.5px solid transparent;
}
.do-action-submit  { background: #003087; color: #FFD100; }
.do-action-submit:hover  { background: #002060; color: #FFD100; }
.do-action-print   { background: #f3f4f6; color: #374151; border-color: #e5e7eb; }
.do-action-print:hover   { background: #e5e7eb; }
.do-action-invoice { background: #f0fdf4; color: #059669; border-color: #bbf7d0; }
.do-action-invoice:hover { background: #059669; color: #fff; }
</style>
@endsection
