@extends('shared.admin.layout')

@section('title', 'Audit Logs')
@section('page-title', 'Audit Logs')

@section('breadcrumb')
    <li class="breadcrumb-item active">Audit Logs</li>
@endsection

@section('content')

<div class="row g-4">
    {{-- System Audit Logs --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                <span><i class="bi bi-shield-check me-2 text-success"></i>System Audit Trail</span>
                <span class="text-muted" style="font-size:.8rem;">{{ $logs->total() }} total entries</span>
            </div>
            <div class="card-body border-bottom p-3">
                <form method="GET" action="{{ route('admin.audit-logs') }}" class="d-flex gap-2 align-items-end flex-wrap">
                    <div>
                        <label class="form-label mb-1" style="font-size:.78rem;">Filter by Action</label>
                        <input type="text" name="action" class="form-control form-control-sm"
                               value="{{ request('action') }}" placeholder="e.g. login, create, update..."
                               style="width:220px;">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    @if(request('action'))
                    <a href="{{ route('admin.audit-logs') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                    @endif
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Timestamp</th>
                            <th>Officer</th>
                            <th>Action</th>
                            <th>Affected Record</th>
                            <th>References</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td class="px-4" style="font-size:.78rem; white-space:nowrap; color:#6b7280;">
                                {{ \Carbon\Carbon::parse($log->timestamp)->format('d M Y, H:i:s') }}
                            </td>
                            <td style="font-size:.85rem;">
                                @if($log->user_id)
                                    <span class="text-muted">User #{{ $log->user_id }}</span>
                                @else
                                    <span class="text-muted">System</span>
                                @endif
                            </td>
                            <td>
                                <code style="font-size:.78rem; background:#f3f4f6; padding:2px 7px; border-radius:4px; color:#1a1a2e;">{{ $log->action }}</code>
                            </td>
                            <td style="font-size:.82rem; color:#4b5563;">
                                {{ $log->affected_record ?? '-' }}
                            </td>
                            <td style="font-size:.78rem; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:#6b7280;">
                                @if($log->supplier_id) Vendor #{{ $log->supplier_id }} @endif
                                @if($log->do_id) DO #{{ $log->do_id }} @endif
                                @if($log->invoice_id) INV #{{ $log->invoice_id }} @endif
                                @if(!$log->supplier_id && !$log->do_id && !$log->invoice_id) — @endif
                            </td>
                            <td style="font-size:.78rem; color:#6b7280;">-</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-journal-text display-6 d-block mb-2"></i>
                                No audit log entries found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
            <div class="card-footer py-3 px-4 bg-white">
                {{ $logs->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>

    {{-- Vendor Registry Logs --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-shop me-2" style="color:#7c3aed;"></i>Vendor Registry Access Log
                <span class="badge rounded-pill ms-2" style="background:#ede9fe; color:#5b21b6; font-size:.72rem;">Last 20</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Time</th>
                            <th>Action</th>
                            <th>Email</th>
                            <th>Supplier</th>
                            <th>Result</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registryLogs as $log)
                        <tr>
                            <td class="px-4" style="font-size:.78rem; white-space:nowrap; color:#6b7280;">
                                {{ \Carbon\Carbon::parse($log->logged_at)->format('d M Y, H:i:s') }}
                            </td>
                            <td>
                                <code style="font-size:.78rem; background:#f3e8ff; padding:2px 7px; border-radius:4px; color:#5b21b6;">{{ $log->action }}</code>
                            </td>
                            <td style="font-size:.82rem;">{{ $log->email ?? '-' }}</td>
                            <td style="font-size:.82rem;">
                                @if($log->vendor)
                                    {{ $log->vendor->company_name }}
                                @elseif($log->supplier_id)
                                    <span class="text-muted">#{{ $log->supplier_id }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->result === 'success')
                                    <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25" style="font-size:.7rem;">Success</span>
                                @elseif($log->result === 'denied')
                                    <span class="badge bg-danger bg-opacity-15 text-danger border border-danger border-opacity-25" style="font-size:.7rem;">Denied</span>
                                @elseif($log->result === 'not_found')
                                    <span class="badge bg-secondary bg-opacity-15 text-secondary border border-secondary border-opacity-25" style="font-size:.7rem;">Not Found</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25" style="font-size:.7rem;">{{ $log->result }}</span>
                                @endif
                            </td>
                            <td style="font-size:.78rem; color:#6b7280;">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4" style="font-size:.85rem;">No registry log entries</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
