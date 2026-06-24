@extends('layouts.app')
@section('title', 'PO List — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'po.index'])
    <div class="v-main" style="background:#f5f8fc;">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-file-earmark-text"></i> PO List</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>PO List</span>
                </div>
            </div>
            <div>
                <a href="{{ route('vendor.po.create') }}" class="btn-new">
                    <i class="bi bi-plus-lg"></i> Submit New PO
                </a>
            </div>
        </div>

        <div class="v-content">

            @if(session('success'))
                <div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash flash-err"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif

            {{-- Stats --}}
            <div class="stat-grid">
                <div class="stat-card stat-all">
                    <div class="stat-icon"><i class="bi bi-folder2-open"></i></div>
                    <div class="stat-body">
                        <div class="stat-num">{{ $counts['all'] }}</div>
                        <div class="stat-lbl">Total</div>
                    </div>
                </div>
                <div class="stat-card stat-submitted">
                    <div class="stat-icon"><i class="bi bi-send"></i></div>
                    <div class="stat-body">
                        <div class="stat-num">{{ $counts['submitted'] }}</div>
                        <div class="stat-lbl">Submitted</div>
                    </div>
                </div>
                <div class="stat-card stat-review">
                    <div class="stat-icon"><i class="bi bi-search"></i></div>
                    <div class="stat-body">
                        <div class="stat-num">{{ $counts['under_review'] }}</div>
                        <div class="stat-lbl">Under Review</div>
                    </div>
                </div>
                <div class="stat-card stat-approved">
                    <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="stat-body">
                        <div class="stat-num">{{ $counts['approved'] }}</div>
                        <div class="stat-lbl">Approved</div>
                    </div>
                </div>
                <div class="stat-card stat-rejected">
                    <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                    <div class="stat-body">
                        <div class="stat-num">{{ $counts['rejected'] }}</div>
                        <div class="stat-lbl">Rejected</div>
                    </div>
                </div>
            </div>

            {{-- Approved PO notice --}}
            @if($counts['approved'] > 0)
            <div class="tip-box">
                <i class="bi bi-check-circle-fill" style="color:#059669;flex-shrink:0;"></i>
                <span>
                    You have <strong>{{ $counts['approved'] }} approved PO Number(s)</strong>.
                    You can now <a href="{{ route('vendor.do.index') }}">create a Delivery Order</a> using these PO Numbers.
                </span>
            </div>
            @endif

            {{-- PO List Table --}}
            <div class="table-card">
                <div class="table-card-header">
                    <span><i class="bi bi-files" style="color:#003087;margin-right:6px;"></i> Purchase Order Submissions</span>
                    @if($submissions->isNotEmpty())
                        <span class="table-count">{{ $submissions->count() }} records</span>
                    @endif
                </div>

                @if($submissions->isEmpty())
                <div class="table-empty">
                    <i class="bi bi-inbox"></i>
                    <p>No PO submissions yet.</p>
                    <a href="{{ route('vendor.po.create') }}" class="btn-new-sm">
                        <i class="bi bi-plus-lg"></i> Submit Your First PO
                    </a>
                </div>
                @else
                <div class="table-scroll">
                    <table class="po-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>PO Number</th>
                                <th>Purchase Order Document</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                                <th>Rejection Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($submissions as $sub)
                            @php
                                $ext    = strtolower(pathinfo($sub->file_path, PATHINFO_EXTENSION));
                                $isImg  = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                                $fileIcon = $isImg ? 'bi-file-earmark-image' : 'bi-file-earmark-pdf';
                            @endphp
                            <tr>
                                <td class="id-col">{{ $sub->id }}</td>
                                <td>
                                    @if($sub->po_number)
                                        <span class="po-number-chip">{{ $sub->po_number }}</span>
                                        @if($sub->status === 'approved')
                                            <div style="font-size:11px;color:#059669;margin-top:3px;">
                                                <i class="bi bi-check-circle-fill"></i> Approved — use in DO List
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted" style="font-size:12px;color:#9ca3af;">Pending approval</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sub->file_path)
                                        <a href="{{ asset('storage/' . $sub->file_path) }}"
                                           target="_blank" class="doc-link">
                                            <i class="bi {{ $fileIcon }}"></i>
                                            View Document
                                        </a>
                                    @else
                                        <span style="color:#d1d5db;font-size:12px;">—</span>
                                    @endif
                                </td>
                                <td class="date-col">
                                    {{ $sub->created_at?->format('d M Y') }}<br>
                                    <span style="font-size:11px;color:#9ca3af;">{{ $sub->created_at?->format('H:i') }}</span>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $sub->status }}">
                                        @if($sub->status === 'submitted')    <i class="bi bi-send"></i> Submitted
                                        @elseif($sub->status === 'under_review') <i class="bi bi-search"></i> Under Review
                                        @elseif($sub->status === 'approved') <i class="bi bi-check-circle-fill"></i> Approved
                                        @elseif($sub->status === 'rejected') <i class="bi bi-x-circle-fill"></i> Rejected
                                        @else {{ ucfirst(str_replace('_', ' ', $sub->status)) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="reason-col">
                                    @if($sub->status === 'rejected' && $sub->reason)
                                        <div class="rejection-reason">
                                            <i class="bi bi-exclamation-circle"></i>
                                            {{ $sub->reason }}
                                        </div>
                                    @else
                                        <span style="color:#d1d5db;font-size:12px;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

<style>
.btn-new {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 18px; border-radius: 8px;
    background: #003087; color: #fff;
    font-weight: 700; font-size: 13.5px;
    text-decoration: none; transition: all .18s;
}
.btn-new:hover { background: #FFD100; color: #1A1A1A; }

.flash {
    display: flex; align-items: center; gap: 8px;
    border-radius: 8px; padding: 12px 16px;
    font-size: 13.5px; font-weight: 600; margin-bottom: 20px;
}
.flash-ok  { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
.flash-err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

/* Stats */
.stat-grid {
    display: grid; grid-template-columns: repeat(5, 1fr);
    gap: 14px; margin-bottom: 20px;
}
.stat-card {
    display: flex; align-items: center; gap: 12px;
    background: #fff; border-radius: 10px;
    padding: 14px 16px; border: 1px solid #e5e7eb;
    box-shadow: 0 2px 6px rgba(0,0,0,.04);
}
.stat-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.stat-num { font-size: 22px; font-weight: 900; color: #1A1A1A; line-height: 1; }
.stat-lbl { font-size: 11px; color: #6b7280; font-weight: 600; margin-top: 3px; }
.stat-all      .stat-icon { background: #f1f5f9; color: #475569; }
.stat-submitted .stat-icon { background: #eff6ff; color: #003087; }
.stat-review   .stat-icon { background: #faf5ff; color: #7c3aed; }
.stat-approved .stat-icon { background: #dcfce7; color: #166534; }
.stat-rejected .stat-icon { background: #fef2f2; color: #dc2626; }

/* Tip box */
.tip-box {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px; background: #f0fdf4; border: 1px solid #bbf7d0;
    border-radius: 10px; margin-bottom: 20px; font-size: 13px; color: #166534;
}
.tip-box a { color: #059669; font-weight: 700; text-decoration: underline; }

/* Table card */
.table-card {
    background: #fff; border-radius: 12px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
    overflow: hidden;
}
.table-card-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 20px; border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px; font-weight: 700; color: #1A1A1A;
    background: #fafafa;
}
.table-count {
    font-size: 12px; color: #9ca3af; font-weight: 600;
    background: #f3f4f6; padding: 2px 10px; border-radius: 20px;
}
.table-scroll { overflow-x: auto; }
.po-table { width: 100%; border-collapse: collapse; }
.po-table th {
    padding: 11px 16px; font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .06em;
    color: #9ca3af; background: #fafafa;
    border-bottom: 1px solid #e5e7eb; white-space: nowrap;
}
.po-table td {
    padding: 13px 16px; font-size: 13.5px; color: #374151;
    border-bottom: 1px solid #f9fafb; vertical-align: top;
}
.po-table tr:last-child td { border-bottom: none; }
.po-table tr:hover td { background: #f9fafb; }
.id-col { color: #9ca3af; font-size: 12px; white-space: nowrap; }
.date-col { white-space: nowrap; font-size: 12.5px; }
.reason-col { max-width: 220px; }

.po-number-chip {
    font-family: 'Courier New', monospace; font-weight: 800; font-size: 13px;
    color: #059669; background: #f0fdf4; border: 1px solid #bbf7d0;
    padding: 3px 10px; border-radius: 6px; display: inline-block;
}
.doc-link {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 11px; border-radius: 6px;
    font-size: 12.5px; font-weight: 700;
    background: #eff6ff; color: #003087; border: 1px solid #bfdbfe;
    text-decoration: none; transition: all .15s; white-space: nowrap;
}
.doc-link:hover { background: #003087; color: #fff; border-color: #003087; }

.status-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700; white-space: nowrap;
}
.status-badge.status-submitted    { background: #eff6ff; color: #003087; }
.status-badge.status-under_review { background: #faf5ff; color: #7c3aed; }
.status-badge.status-approved     { background: #dcfce7; color: #166534; }
.status-badge.status-rejected     { background: #fef2f2; color: #dc2626; }

.rejection-reason {
    font-size: 12px; color: #dc2626; font-weight: 600;
    display: flex; align-items: flex-start; gap: 5px; line-height: 1.4;
}

/* Empty state */
.table-empty {
    display: flex; flex-direction: column; align-items: center;
    padding: 60px 20px; gap: 12px; color: #9ca3af;
}
.table-empty i { font-size: 48px; }
.table-empty p { font-size: 15px; font-weight: 600; margin: 0; }
.btn-new-sm {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 18px; border-radius: 8px;
    background: #003087; color: #fff; font-weight: 700; font-size: 13px;
    text-decoration: none; transition: all .18s; margin-top: 4px;
}
.btn-new-sm:hover { background: #FFD100; color: #1A1A1A; }

@media (max-width:1200px) { .stat-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width:640px)  { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
@endsection
