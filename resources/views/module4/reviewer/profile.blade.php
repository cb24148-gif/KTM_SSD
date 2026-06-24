@extends('module4.reviewer.layout')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('breadcrumb')
    <li class="breadcrumb-item active">My Profile</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">

        @include('shared.profile-photo-card')

        <div class="card">
            <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                <i class="bi bi-person-badge text-primary" style="font-size:1rem;"></i>
                <span style="font-size:.9rem; font-weight:700;">Account Information</span>
            </div>
            <div class="card-body px-4 py-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Username</label>
                        <div style="font-size:.95rem; font-weight:600; color:#1a1a2e;">{{ $user->username }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Email</label>
                        <div style="font-size:.95rem; color:#1a1a2e;">{{ $user->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Role</label>
                        <div><span class="role-badge role-reviewer">{{ ucfirst($user->role) }}</span></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Status</label>
                        <div style="font-size:.95rem; color:#065f46; font-weight:600;">{{ ucfirst($user->status) }}</div>
                    </div>
                    @if($user->last_login)
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Last Login</label>
                        <div style="font-size:.88rem; color:#6b7280;">{{ $user->last_login->format('d M Y, H:i') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
