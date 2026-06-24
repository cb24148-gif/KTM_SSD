@extends('module4.reviewer.layout')

@section('title', 'Approval History')
@section('page-title', 'Approval History')
@section('breadcrumb')
<li class="breadcrumb-item active">History</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-truck me-2 text-muted"></i>DO Review History
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">DO Number</th>
                            <th>PO Number</th>
                            <th>Supplier</th>
                            <th>Decision</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDos as $do)
                        <tr>
                            <td class="px-4 fw-semibold">
                                <a href="{{ route('reviewer.do.show', $do->do_id) }}" class="text-decoration-none">
                                    {{ $do->do_number }}
                                </a>
                            </td>
                            <td class="text-muted" style="font-size:.82rem;font-family:monospace;">{{ $do->po_number ?? '—' }}</td>
                            <td style="font-size:.82rem;">{{ $do->supplier?->supplier_name ?? '—' }}</td>
                            <td>
                                <span class="status-chip chip-{{ $do->status }}">{{ ucfirst(str_replace('_',' ',$do->status)) }}</span>
                            </td>
                            <td class="text-muted" style="font-size:.78rem;">
                                {{ $do->updated_at?->format('d M Y') ?? '—' }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No history yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
