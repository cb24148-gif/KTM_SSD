@extends('shared.admin.layout')

@section('title', 'Vendors / Suppliers')
@section('page-title', 'Vendors / Suppliers')

@section('breadcrumb')
    <li class="breadcrumb-item active">Vendors</li>
@endsection

@section('content')

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Vendors</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card text-center">
            <div class="stat-value text-success">{{ $stats['active'] }}</div>
            <div class="stat-label">Active</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card text-center">
            <div class="stat-value text-danger">{{ $stats['inactive'] }}</div>
            <div class="stat-label">Inactive</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
        <span><i class="bi bi-shop me-2" style="color:#5b21b6;"></i>Supplier Registry ({{ $vendors->count() }})</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Supplier Name</th>
                    <th>Vendor No.</th>
                    <th>Contact Person</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Login Account</th>
                    <th>DOs</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendors as $vendor)
                <tr>
                    <td class="px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:8px;background:#5b21b6;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($vendor->supplier_name,0,2)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:.88rem;">{{ $vendor->supplier_name }}</div>
                                @if($vendor->billing_address)
                                    <div style="font-size:.72rem;color:#9ca3af;" title="{{ $vendor->billing_address }}">{{ Str::limit($vendor->billing_address, 30) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><code style="font-size:.8rem;">{{ $vendor->vendor_number ?? '-' }}</code></td>
                    <td style="font-size:.83rem;">{{ $vendor->contact_person ?? '-' }}</td>
                    <td style="font-size:.82rem;">{{ $vendor->email ?? '-' }}</td>
                    <td style="font-size:.82rem;">{{ $vendor->phone ?? '-' }}</td>
                    <td>
                        @if($vendor->isActive())
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.72rem;">Active</span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.72rem;">Inactive</span>
                        @endif
                    </td>
                    <td>
                        @if(isset($customersByEmail[$vendor->email]))
                            @php $acc = $customersByEmail[$vendor->email]; @endphp
                            <div style="font-size:.8rem;">
                                <i class="bi bi-person-check-fill text-success me-1"></i>
                                <span class="fw-semibold">{{ $acc->username }}</span>
                            </div>
                            <div style="font-size:.72rem;color:#6b7280;">
                                {{ $acc->status === 'active' ? '✓ Active login' : '✗ Inactive login' }}
                            </div>
                        @else
                            <span style="font-size:.78rem;color:#dc2626;">
                                <i class="bi bi-exclamation-triangle me-1"></i>No login
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $doCounts[$vendor->supplier_id] ?? 0 }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-shop display-6 d-block mb-2"></i>
                        No suppliers found in the registry.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
