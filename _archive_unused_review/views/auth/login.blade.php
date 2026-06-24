@extends('layouts.app')

@section('title', 'Login - KTM eDOIS')

@section('content')
<div class="login-page">

    {{-- Background track lines --}}
    <div class="track-line track-left"></div>
    <div class="track-line track-right"></div>

    <div class="login-card">

        {{-- Header --}}
        <div class="card-header-bar">
            <div class="header-inner">
                <div class="logo-badge">
                    <img src="{{ asset('images/ktmb-logo-transparent.png') }}" alt="KTM" class="header-logo-img">
                </div>
                <div>
                    <h1 class="brand-title">KTM eDOIS</h1>
                    <p class="brand-sub">Electronic Delivery Order &amp; Invoice System</p>
                </div>
            </div>
            <div class="track-decor">
                <span class="rail"></span>
                <span class="sleeper"></span><span class="sleeper"></span><span class="sleeper"></span>
                <span class="sleeper"></span><span class="sleeper"></span><span class="sleeper"></span>
                <span class="rail"></span>
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body-area">

            @if ($errors->any())
                <div class="alert-box alert-error">
                    <span class="alert-icon">&#9888;</span>
                    <div>
                        <strong>Login Failed</strong>
                        @foreach ($errors->all() as $error)
                            <div class="alert-msg">{{ $error }}</div>
                        @endforeach
                    </div>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert-box alert-success auto-dismiss-alert">
                    <span class="alert-icon">&#10003;</span>
                    <div>{{ session('success') }}</div>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.login') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email or Username</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input type="text"
                               id="email"
                               name="email"
                               placeholder="Enter your email or username"
                               value="{{ old('email') }}"
                               class="field-input @error('email') input-error @enderror"
                               required autofocus>
                    </div>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Enter your password"
                               class="field-input @error('password') input-error @enderror"
                               required>
                        <button type="button" class="toggle-pw" id="togglePassword" aria-label="Show password">
                            <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row-between">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" value="1" id="remember">
                        <span class="custom-check"></span>
                        Remember me
                    </label>
                    <a href="{{ route('auth.forgot-password') }}" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <span>Login</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div class="card-footer-bar">
            &copy; 2026 Keretapi Tanah Melayu Berhad. All rights reserved.
        </div>
    </div>
</div>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0d1b2a;
    background-image:
        radial-gradient(ellipse at 20% 50%, rgba(0, 48, 135, 0.35) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(200, 16, 46, 0.15) 0%, transparent 50%);
    padding: 24px;
    position: relative;
    overflow: hidden;
}

/* Background track lines */
.track-line {
    position: absolute;
    top: 0; bottom: 0;
    width: 2px;
    background: repeating-linear-gradient(
        to bottom,
        rgba(255,255,255,0.04) 0px,
        rgba(255,255,255,0.04) 20px,
        transparent 20px,
        transparent 32px
    );
}
.track-left  { left: 18%; }
.track-right { right: 18%; }

/* Card */
.login-card {
    width: 100%;
    max-width: 440px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.06);
    position: relative;
    z-index: 1;
}

/* Header */
.card-header-bar {
    background: linear-gradient(135deg, #003087 0%, #C8102E 100%);
    padding: 28px 32px 0;
    position: relative;
}
.header-inner {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}
.logo-badge {
    flex-shrink: 0;
}
.header-logo-img {
    height: 44px;
    width: auto;
    display: block;
    object-fit: contain;
}
.brand-title {
    font-size: 26px;
    font-weight: 800;
    color: #fff;
    letter-spacing: 0.5px;
    line-height: 1.1;
}
.brand-sub {
    font-size: 12px;
    color: rgba(255,255,255,0.75);
    margin-top: 3px;
    letter-spacing: 0.3px;
}

/* Track decoration */
.track-decor {
    display: flex;
    flex-direction: column;
    gap: 0;
}
.rail {
    display: block;
    height: 3px;
    background: rgba(255,255,255,0.35);
    border-radius: 2px;
}
.sleeper {
    display: block;
    height: 8px;
    background: transparent;
    position: relative;
}
.sleeper::before {
    content: '';
    position: absolute;
    left: 8%;
    right: 8%;
    top: 50%;
    height: 2px;
    background: rgba(255,255,255,0.18);
    border-radius: 1px;
    transform: translateY(-50%);
}

/* Body */
.card-body-area {
    background: #ffffff;
    padding: 32px 32px 24px;
}

/* Alerts */
.alert-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13.5px;
}
.alert-error  { background: #fff5f5; border: 1px solid #fca5a5; color: #991b1b; }
.alert-success{ background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
.alert-icon   { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.alert-msg    { margin-top: 2px; }
.alert-close  { margin-left: auto; background: none; border: none; cursor: pointer; font-size: 18px; opacity: 0.5; line-height: 1; flex-shrink: 0; }
.alert-close:hover { opacity: 1; }
.auto-dismiss-alert { transition: opacity 0.3s ease, transform 0.3s ease; }

/* Fields */
.field-group  { margin-bottom: 18px; }
.field-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 7px;
}
.input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.input-icon {
    position: absolute;
    left: 12px;
    color: #9ca3af;
    display: flex;
    align-items: center;
    pointer-events: none;
}
.field-input {
    width: 100%;
    padding: 11px 42px 11px 38px;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    color: #111827;
    background: #f9fafb;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    outline: none;
}
.field-input:focus {
    border-color: #003087;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(0, 48, 135, 0.1);
}
.field-input.input-error { border-color: #ef4444; }
.field-error {
    display: block;
    margin-top: 5px;
    font-size: 12px;
    color: #dc2626;
}
.toggle-pw {
    position: absolute;
    right: 12px;
    background: none;
    border: none;
    cursor: pointer;
    color: #9ca3af;
    display: flex;
    align-items: center;
    padding: 2px;
    transition: color 0.2s;
}
.toggle-pw:hover { color: #374151; }

/* Row */
.row-between {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
}
.remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #4b5563;
    cursor: pointer;
    user-select: none;
}
.remember-label input[type="checkbox"] { display: none; }
.custom-check {
    width: 16px;
    height: 16px;
    border: 1.5px solid #d1d5db;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f9fafb;
    flex-shrink: 0;
    transition: all 0.15s;
}
.remember-label input:checked + .custom-check {
    background: #003087;
    border-color: #003087;
}
.remember-label input:checked + .custom-check::after {
    content: '';
    width: 4px;
    height: 7px;
    border: 2px solid white;
    border-top: none;
    border-left: none;
    transform: rotate(45deg) translate(-1px, -1px);
    display: block;
}
.forgot-link {
    font-size: 13px;
    color: #C8102E;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}
.forgot-link:hover { color: #9b0d22; text-decoration: underline; }

/* Login button */
.login-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px;
    background: linear-gradient(135deg, #003087 0%, #C8102E 100%);
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 14px rgba(200, 16, 46, 0.3);
}
.login-btn:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(200, 16, 46, 0.4);
}
.login-btn:active { transform: translateY(0); }

/* Footer */
.card-footer-bar {
    background: #f3f4f6;
    padding: 14px 32px;
    text-align: center;
    font-size: 11.5px;
    color: #9ca3af;
    border-top: 1px solid #e5e7eb;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var alert = document.querySelector('.auto-dismiss-alert');
        if (alert) {
            setTimeout(function () {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-6px)';
                setTimeout(function () { alert.remove(); }, 300);
            }, 3000);
        }
    });

    const btn = document.getElementById('togglePassword');
    const pw  = document.getElementById('password');
    const eye = document.getElementById('eye-icon');

    btn.addEventListener('click', function () {
        const show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        eye.innerHTML = show
            ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
            : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    });
</script>
@endsection
