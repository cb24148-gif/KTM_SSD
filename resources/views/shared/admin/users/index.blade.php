@extends('shared.admin.layout')

@section('title', 'Manage Users')
@section('page-title', 'Manage Users')

@section('breadcrumb')
    <li class="breadcrumb-item active">Users</li>
@endsection

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Create User
    </a>
</div>

{{-- Stats strip --}}
<div class="row g-3 mb-4">
    @php $roleCounts = $users->groupBy('role')->map->count(); @endphp
    @foreach([
        'admin'      => ['Admin',      '#92400e','#fef3c7'],
        'vendor'     => ['Vendor',     '#5b21b6','#ede9fe'],
        'reviewer'   => ['Reviewer',   '#1e40af','#dbeafe'],
        'finance'    => ['Finance',    '#065f46','#d1fae5'],
        'management' => ['Management', '#374151','#f3f4f6'],
    ] as $role => [$label, $color, $bg])
    <div class="col">
        <div class="stat-card text-center" style="border-top: 3px solid {{ $bg }};">
            <div style="font-size:1.4rem;font-weight:800;color:{{ $color }};">{{ $roleCounts[$role] ?? 0 }}</div>
            <div style="font-size:.75rem;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
        <span><i class="bi bi-people me-2"></i>All Users ({{ $users->count() }})</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">#</th>
                    <th>Username</th>
                    <th>Email / Linked Supplier</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="px-4 text-muted" style="font-size:.78rem;">{{ $user->user_id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:50%;background:{{ $user->role === 'vendor' ? '#5b21b6' : '#003087' }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($user->username,0,1)) }}
                            </div>
                            <span class="fw-semibold">{{ $user->username }}</span>
                            @if($user->user_id === session('user_id'))
                                <span class="badge bg-warning text-dark" style="font-size:.65rem;">You</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-size:.83rem;color:#4b5563;">{{ $user->email }}</div>
                        @if($user->role === 'vendor' && isset($suppliersByEmail[$user->email]))
                            @php $sup = $suppliersByEmail[$user->email]; @endphp
                            <div class="d-flex align-items-center gap-1 mt-1">
                                <i class="bi bi-shop" style="font-size:.72rem;color:#5b21b6;"></i>
                                <span style="font-size:.75rem;color:#5b21b6;font-weight:600;">
                                    {{ $sup->supplier_name }} &middot; #{{ $sup->vendor_number }}
                                </span>
                            </div>
                        @elseif($user->role === 'vendor')
                            <div style="font-size:.72rem;color:#dc2626;margin-top:2px;">
                                <i class="bi bi-exclamation-triangle me-1"></i>No supplier record linked
                            </div>
                        @endif
                    </td>
                    <td>
                        <span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span>
                    </td>
                    <td>
                        @if($user->status === 'active')
                            <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25" style="font-size:.72rem;">Active</span>
                        @else
                            <span class="badge bg-danger bg-opacity-15 text-danger border border-danger border-opacity-25" style="font-size:.72rem;">Inactive</span>
                        @endif
                    </td>
                    <td style="font-size:.8rem;color:#6b7280;">
                        {{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->format('d M Y, H:i') : 'Never' }}
                    </td>
                    <td class="text-end px-4">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.users.edit', $user->user_id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->user_id !== session('user_id'))
                            <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST"
                                  onsubmit="return confirm('Delete user {{ $user->username }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-people display-6 d-block mb-2"></i>
                        No users found.
                        <a href="{{ route('admin.users.create') }}">Create the first user</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
