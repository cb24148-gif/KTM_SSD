@extends('shared.admin.layout')

@section('title', 'Create User')
@section('page-title', 'Create User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0 ps-3" style="font-size:.85rem;">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            {{-- Step 1: Role --}}
            <div class="card mb-4">
                <div class="card-header py-3 px-4">
                    <i class="bi bi-person-badge me-2 text-primary"></i>Step 1 - Select Role
                </div>
                <div class="card-body p-4">
                    <div class="mb-3 p-2 rounded" style="background:#eff6ff;border:1px solid #bfdbfe;font-size:.78rem;color:#1e40af;">
                        <i class="bi bi-info-circle me-1"></i>
                        Vendor / Supplier accounts are managed through the <a href="{{ route('admin.vendors.index') }}" class="fw-semibold text-decoration-none" style="color:#1e40af;">Vendors / Suppliers</a> page. You cannot create a vendor account from here.
                    </div>
                    <div class="row g-2">
                        @foreach([
                            ['admin',      'Admin',      'shield-lock',  'Full system access',             'fef3c7','92400e'],
                            ['reviewer',   'Reviewer',   'search',       'Review and approve PO / DO',     'dbeafe','1e40af'],
                            ['finance',    'Finance',    'cash-stack',   'Invoice and payment management',  'd1fae5','065f46'],
                            ['management', 'Management', 'bar-chart',    'View-only reporting dashboard',   'f3f4f6','374151'],
                        ] as [$val, $label, $icon, $desc, $bg, $color])
                        <div class="col-md-6 col-6">
                            <label class="role-card w-100" data-role="{{ $val }}">
                                <input type="radio" name="_role_pick" value="{{ $val }}"
                                       {{ old('role', 'admin') === $val ? 'checked' : '' }}
                                       class="d-none">
                                <div class="role-card-inner" style="--bg:#{{ $bg }};--color:#{{ $color }};">
                                    <div class="role-icon"><i class="bi bi-{{ $icon }}"></i></div>
                                    <div class="role-name">{{ $label }}</div>
                                    <div class="role-desc">{{ $desc }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="role" id="hiddenRole" value="{{ old('role', 'admin') }}">
                    <div class="mt-3 p-2 rounded" style="background:#fffbeb;border:1px solid #fde68a;font-size:.78rem;color:#92400e;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Management</strong> role is view-only. They cannot approve POs, DOs, or process invoices.
                    </div>
                </div>
            </div>

            {{-- Step 2: Account details --}}
            <div class="card mb-4">
                <div class="card-header py-3 px-4">
                    <i class="bi bi-envelope me-2 text-primary"></i>Step 2 - Account Details
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username"
                                   class="form-control @error('username') is-invalid @enderror"
                                   value="{{ old('username') }}" placeholder="e.g. john_finance" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="user@example.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active"   {{ old('status','active') === 'active'   ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status','active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 3: Password --}}
            <div class="card mb-4">
                <div class="card-header py-3 px-4">
                    <i class="bi bi-key me-2 text-primary"></i>Step 3 - Set Password
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 characters" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation"
                                   class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Create Account
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .role-card { cursor: pointer; }
    .role-card-inner {
        border: 2px solid #e5e7eb; border-radius: 10px;
        padding: 1rem .75rem; text-align: center;
        transition: all .15s; background: #fff;
    }
    .role-card.selected .role-card-inner {
        border-color: var(--color);
        background: color-mix(in srgb, var(--color) 8%, white);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--color) 20%, transparent);
    }
    .role-icon { font-size: 1.4rem; color: var(--color); margin-bottom: .4rem; }
    .role-name { font-size: .85rem; font-weight: 700; color: #1a1a2e; }
    .role-desc { font-size: .72rem; color: #6b7280; margin-top: .2rem; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleCards  = document.querySelectorAll('.role-card');
    const hiddenRole = document.getElementById('hiddenRole');

    function applyRole(val) {
        hiddenRole.value = val;
        roleCards.forEach(c => c.classList.toggle('selected', c.dataset.role === val));
    }

    roleCards.forEach(card => card.addEventListener('click', () => applyRole(card.dataset.role)));
    applyRole(hiddenRole.value || 'admin');
});
</script>
@endpush
