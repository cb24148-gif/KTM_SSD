@extends('layouts.app')
@section('title', 'DO List — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'do.index'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-title"><i class="bi bi-list-ul"></i> DO List</div>
            <div class="v-topbar-actions">
                <a href="{{ route('vendor.do.create') }}" class="btn-new">
                    <i class="bi bi-plus-lg"></i> Create New DO
                </a>
            </div>
        </div>

        <div class="v-content">

            @if(session('success'))
            <div class="flash flash-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="flash flash-error"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif

            {{-- Stat cards --}}
            <div class="stat-grid">
                <div class="stat-card all">
                    <div class="stat-icon"><i class="bi bi-folder2-open"></i></div>
                    <div class="stat-body"><div class="stat-num">{{ $counts['all'] }}</div><div class="stat-lbl">All Orders</div></div>
                </div>
                <div class="stat-card submitted">
                    <div class="stat-icon"><i class="bi bi-send"></i></div>
                    <div class="stat-body"><div class="stat-num">{{ $counts['submitted'] }}</div><div class="stat-lbl">Submitted</div></div>
                </div>
                <div class="stat-card review">
                    <div class="stat-icon"><i class="bi bi-search"></i></div>
                    <div class="stat-body"><div class="stat-num">{{ $counts['under_review'] }}</div><div class="stat-lbl">Under Review</div></div>
                </div>
                <div class="stat-card approved">
                    <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="stat-body"><div class="stat-num">{{ $counts['approved'] }}</div><div class="stat-lbl">Approved</div></div>
                </div>
                <div class="stat-card rejected">
                    <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                    <div class="stat-body"><div class="stat-num">{{ $counts['rejected'] }}</div><div class="stat-lbl">Rejected</div></div>
                </div>
            </div>

            {{-- DO Table --}}
            <div class="table-card">
                <div class="table-card-header">
                    <span>Delivery Orders</span>
                    @if($dos->isNotEmpty())
                        <span class="table-count">{{ $dos->count() }} records</span>
                    @endif
                </div>

                @if($dos->isEmpty())
                <div class="table-empty">
                    <i class="bi bi-inbox"></i>
                    <p>No delivery orders yet.</p>
                    <a href="{{ route('vendor.do.create') }}" class="btn-new-sm">
                        <i class="bi bi-plus-lg"></i> Create your first DO
                    </a>
                </div>
                @else
                <div class="table-scroll">
                    <table class="do-table">
                        <thead>
                            <tr>
                                <th>DO Number</th>
                                <th>PO Number</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th>Rejection Reason</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($dos as $do)
                            <tr>
                                <td class="do-num">
                                    <a href="{{ route('vendor.do.show', $do->do_id) }}">{{ $do->do_number }}</a>
                                </td>
                                <td class="mono">{{ $do->po_number ?? '—' }}</td>
                                <td class="date-col">{{ $do->created_at?->format('d M Y') ?? '—' }}</td>
                                <td>
                                    @php $st = $do->status; @endphp
                                    <span class="status-badge {{ $st }}">
                                        @if($st === 'draft')         <i class="bi bi-floppy"></i> Draft
                                        @elseif($st === 'submitted') <i class="bi bi-send"></i> Submitted
                                        @elseif($st === 'under_review') <i class="bi bi-search"></i> Under Review
                                        @elseif($st === 'approved')  <i class="bi bi-check-circle-fill"></i> Approved
                                        @elseif($st === 'rejected')  <i class="bi bi-x-circle-fill"></i> Rejected
                                        @else {{ ucfirst(str_replace('_', ' ', $st)) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="reason-col">
                                    @if($do->status === 'rejected' && $do->reason)
                                        <div class="rejection-reason">
                                            <i class="bi bi-exclamation-circle"></i> {{ $do->reason }}
                                        </div>
                                    @else
                                        <span style="color:#d1d5db;font-size:12px;">—</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('vendor.do.show', $do->do_id) }}" class="view-btn">
                                        View <i class="bi bi-arrow-right"></i>
                                    </a>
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
.v-topbar-actions { display: flex; gap: 8px; }
.btn-new {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 18px; border-radius: 8px;
    background: #003087; color: #fff; font-weight: 700; font-size: 13.5px;
    text-decoration: none; transition: all .18s;
}
.btn-new:hover { background: #FFD100; color: #1A1A1A; }

.flash {
    display: flex; align-items: center; gap: 8px;
    border-radius: 8px; padding: 12px 16px;
    font-size: 13.5px; font-weight: 600; margin-bottom: 20px;
}
.flash-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
.flash-error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

.stat-grid {
    display: grid; grid-template-columns: repeat(6, 1fr);
    gap: 14px; margin-bottom: 24px;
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
.stat-card.all       .stat-icon { background: #f1f5f9; color: #475569; }
.stat-card.draft     .stat-icon { background: #fffbeb; color: #b45309; }
.stat-card.submitted .stat-icon { background: #eff6ff; color: #003087; }
.stat-card.review    .stat-icon { background: #faf5ff; color: #7c3aed; }
.stat-card.approved  .stat-icon { background: #dcfce7; color: #166534; }
.stat-card.rejected  .stat-icon { background: #fef2f2; color: #dc2626; }

.table-card {
    background: #fff; border-radius: 12px; border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,.05); overflow: hidden;
}
.table-card-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 20px; border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px; font-weight: 700; color: #1A1A1A; background: #fafafa;
}
.table-count {
    font-size: 12px; color: #9ca3af; font-weight: 600;
    background: #f3f4f6; padding: 2px 10px; border-radius: 20px;
}
.table-scroll { overflow-x: auto; }
.do-table { width: 100%; border-collapse: collapse; }
.do-table th {
    padding: 11px 14px; font-size: 10.5px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .06em;
    color: #9ca3af; background: #fafafa;
    border-bottom: 1px solid #e5e7eb; white-space: nowrap;
}
.do-table td {
    padding: 12px 14px; font-size: 13px; color: #374151;
    border-bottom: 1px solid #f9fafb; vertical-align: top;
}
.do-table tr:last-child td { border-bottom: none; }
.do-table tr:hover td { background: #f9fafb; }
.do-num a { font-family: 'Courier New', monospace; font-weight: 700; color: #003087; text-decoration: none; }
.do-num a:hover { text-decoration: underline; }
.mono { font-family: 'Courier New', monospace; font-size: 12.5px; }
.ref-col, .company-col { max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 12px; }
.date-col { font-size: 12px; color: #6b7280; white-space: nowrap; }
.reason-col { max-width: 200px; }

.status-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700; white-space: nowrap;
}
.status-badge.draft        { background: #fffbeb; color: #b45309; }
.status-badge.submitted    { background: #eff6ff; color: #003087; }
.status-badge.under_review { background: #faf5ff; color: #7c3aed; }
.status-badge.approved     { background: #dcfce7; color: #166534; }
.status-badge.rejected     { background: #fef2f2; color: #dc2626; }

.rejection-reason {
    font-size: 11.5px; color: #dc2626; font-weight: 600;
    display: flex; align-items: flex-start; gap: 4px; line-height: 1.4;
}

.view-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: 6px;
    font-size: 12px; font-weight: 700; color: #374151;
    background: #f3f4f6; border: 1px solid #e5e7eb;
    text-decoration: none; transition: all .15s; white-space: nowrap;
}
.view-btn:hover { background: #003087; color: #fff; border-color: #003087; }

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
    text-decoration: none; transition: all .18s;
}
.btn-new-sm:hover { background: #FFD100; color: #1A1A1A; }

@media (max-width:1200px) { .stat-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width:768px)  { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
@endsection
