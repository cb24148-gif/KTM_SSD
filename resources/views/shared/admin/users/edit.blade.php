@extends('shared.admin.layout')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li>
    <li class="breadcrumb-item active">Edit: {{ $user->username }}</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4 d-flex align-items-center gap-3">
                <div style="width:40px;height:40px;border-radius:50%;background:#003087;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">
                    {{ strtoupper(substr($user->username,0,1)) }}
                </div>
                <div>
                    <div class="fw-semibold">{{ $user->username }}</div>
                    <div style="font-size:.78rem;color:#6b7280;">User ID #{{ $user->user_id }}</div>
                </div>
                <div class="ms-auto">
                    <span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span>
                </div>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 ps-3" style="font-size:.85rem;">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.users.update', $user->user_id) }}" method="POST">
                    @csrf @method('PUT')

                    {{-- Linked supplier panel (vendor accounts only) --}}
                    @if($user->role === 'vendor')
                    <div class="mb-4 p-3 rounded-3" style="background:#f8f5ff;border:2px solid #c4b5fd;">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#5b21b6;margin-bottom:.75rem;">
                            <i class="bi bi-database me-1"></i> Linked Supplier - ktm_suppliers
                        </div>
                        @if($linkedSupplier)
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div style="width:40px;height:40px;border-radius:8px;background:#5b21b6;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0;">
                                {{ strtoupper(substr($linkedSupplier->supplier_name,0,2)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $linkedSupplier->supplier_name }}</div>
                                <div style="font-size:.78rem;color:#6b7280;">Vendor #{{ $linkedSupplier->vendor_number }}
                                    @if($linkedSupplier->company_reg_no)
                                        &middot; Reg: {{ $linkedSupplier->company_reg_no }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row g-2" style="font-size:.82rem;">
                            <div class="col-md-6"><span class="text-muted">Email:</span> <strong class="ms-1">{{ $linkedSupplier->email }}</strong></div>
                            <div class="col-md-6"><span class="text-muted">Contact:</span> <span class="ms-1">{{ $linkedSupplier->contact_person ?? '-' }}</span></div>
                            <div class="col-md-6"><span class="text-muted">Phone:</span> <span class="ms-1">{{ $linkedSupplier->phone ?? '-' }}</span></div>
                            <div class="col-md-6">
                                <span class="text-muted">Status:</span>
                                @if($linkedSupplier->isActive())
                                    <span class="badge ms-1" style="background:#d1fae5;color:#065f46;">Active</span>
                                @else
                                    <span class="badge ms-1" style="background:#fee2e2;color:#991b1b;">Inactive</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2" style="font-size:.75rem;color:#5b21b6;">
                            <i class="bi bi-lock-fill me-1"></i>Email is locked to this supplier record.
                        </div>
                        @else
                        <div class="text-warning" style="font-size:.83rem;">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            No supplier record found matching <strong>{{ $user->email }}</strong>.
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="section-heading">Account Details</div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                                   value="{{ old('username', $user->username) }}" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            @if($user->role === 'vendor')
                                <input type="text" class="form-control" value="{{ $user->email }}" disabled>
                                <div class="form-text"><i class="bi bi-lock me-1"></i>Locked to supplier registry email</div>
                            @else
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @endif
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                @foreach(['admin','vendor','reviewer','finance','management'] as $r)
                                    <option value="{{ $r }}" {{ (old('role', $user->role) === $r) ? 'selected' : '' }}>
                                        {{ ucfirst($r) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Management role is view-only - no approve/reject access.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active"   {{ (old('status', $user->status) === 'active')   ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ (old('status', $user->status) === 'inactive') ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="section-heading">Change Password</div>
                    <p class="text-muted mb-3" style="font-size:.82rem;">Leave blank to keep the current password.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 characters">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        @if($user->user_id !== session('user_id'))
        <div class="card mt-3 border-danger border-opacity-50">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-semibold text-danger" style="font-size:.88rem;"><i class="bi bi-exclamation-triangle me-1"></i>Danger Zone</div>
                        <div class="text-muted" style="font-size:.8rem;">Permanently delete this user account. This cannot be undone.</div>
                    </div>
                    <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST"
                          onsubmit="return confirm('Permanently delete {{ $user->username }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
