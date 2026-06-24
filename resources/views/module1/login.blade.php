@extends('layouts.app')

@section('title', 'Login - KTM eDOIS')

@section('content')
<div class="login-page">

    {{-- Decorative diagonal chevron strips --}}
    <div class="chevron-bg" aria-hidden="true">
        <span class="chv chv-1"></span>
        <span class="chv chv-2"></span>
        <span class="chv chv-3"></span>
    </div>

    <div class="login-card">

        {{-- Header --}}
        <div class="card-header-bar">
            <div class="header-inner">
                <div class="logo-badge">
                    <img src="{{ asset('images/ktmb-logo-transparent.png') }}" alt="KTM" class="header-logo-img">
                </div>
                <div class="brand-text-block">
                    <h1 class="brand-title">KTM eDOIS</h1>
                    <p class="brand-sub">Electronic Delivery Order &amp; Invoice System</p>
                </div>
            </div>
            {{-- Yellow chevron accent stripe --}}
            <div class="yellow-stripe" aria-hidden="true"></div>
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
                <div class="alert-box alert-success-box auto-dismiss-alert" id="logoutAlert">
                    <span class="alert-icon">&#10003;</span>
                    <div>{{ session('success') }}</div>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.login') }}">
                @csrf

                <div class="field-group">
                    <label for="credential">Email or Username</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input type="text"
                               id="credential"
                               name="credential"
                               placeholder="Enter your email or username"
                               value="{{ old('credential') }}"
                               class="field-input @error('credential') input-error @enderror"
                               required autofocus>
                    </div>
                    @error('credential')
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
                    <span>Sign In</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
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

/* ── Page background ── */
body { background: #0a1628 !important; }

.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0a1628;
    background-image:
        radial-gradient(ellipse at 15% 60%, rgba(0, 48, 135, 0.45) 0%, transparent 55%),
        radial-gradient(ellipse at 85% 15%, rgba(255, 209, 0, 0.08) 0%, transparent 50%);
    padding: 24px;
    position: relative;
    overflow: hidden;
}

/* ── Decorative chevrons (echo the logo's yellow stripe angle) ── */
.chevron-bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
}
.chv {
    position: absolute;
    display: block;
    width: 3px;
    top: 0;
    bottom: 0;
    transform: skewX(-14deg);
}
.chv-1 { left: 14%;  background: rgba(255, 209, 0, 0.06); }
.chv-2 { left: 16%;  background: rgba(255, 209, 0, 0.04); width: 6px; }
.chv-3 { right: 16%; background: rgba(0, 48, 135, 0.25);  width: 4px; }

/* ── Card ── */
.login-card {
    width: 100%;
    max-width: 620px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow:
        0 30px 70px rgba(0, 0, 0, 0.55),
        0 0 0 1px rgba(255, 209, 0, 0.12);
    position: relative;
    z-index: 1;
}

/* ── Header ── */
.card-header-bar {
    background: #003087;
    padding: 28px 32px 0;
}
.header-inner {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 22px;
}
.logo-badge { flex-shrink: 0; }
.header-logo-img {
    width: 120px;
    height: auto;
    max-height: 90px;
    display: block;
    object-fit: contain;
}
.brand-text-block {
    display: flex;
    flex-direction: column;
    justify-content: center;
    margin-left: 6px;
}
.brand-title {
    font-size: 26px;
    font-weight: 800;
    color: #fff;
    letter-spacing: 0.5px;
    line-height: 1.1;
}
.brand-sub {
    font-size: 11.5px;
    color: rgba(255, 255, 255, 0.70);
    margin-top: 3px;
    letter-spacing: 0.3px;
}

/* KTM yellow chevron stripe — mirrors the logo's diagonal band */
.yellow-stripe {
    height: 6px;
    background: linear-gradient(90deg, #FFD100 0%, #FFD100 65%, #e0b800 100%);
    margin: 0 -32px;           /* bleed to card edge */
    position: relative;
}
.yellow-stripe::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 40px;
    background: #003087;
    clip-path: polygon(0 0, 80% 0, 100% 100%, 0 100%);
}

/* ── Body ── */
.card-body-area {
    background: #ffffff;
    padding: 40px 48px 36px;
}

.alert-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13.5px;
}
.alert-error       { background: #fff5f5; border: 1px solid #fca5a5; color: #991b1b; }
.alert-success-box { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
.alert-icon   { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.alert-msg    { margin-top: 2px; }
.alert-close  { margin-left: auto; background: none; border: none; cursor: pointer; font-size: 18px; opacity: 0.5; line-height: 1; flex-shrink: 0; }
.alert-close:hover { opacity: 1; }
.auto-dismiss-alert { transition: opacity 0.3s ease, transform 0.3s ease; }

.field-group  { margin-bottom: 28px; }
.field-group label {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #1A1A1A;
    margin-bottom: 10px;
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
    padding: 16px 48px 16px 44px;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    font-size: 16px;
    color: #1A1A1A;
    background: #f9fafb;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    outline: none;
}
.field-input:focus {
    border-color: #003087;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(0, 48, 135, 0.12);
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
.toggle-pw:hover { color: #003087; }

.row-between {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
}
.remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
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
    font-size: 14px;
    color: #003087;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}
.forgot-link:hover { color: #FFD100; text-decoration: underline; }

/* ── Yellow CTA button — matches logo's bold yellow stripe ── */
.login-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 20px;
    background: #FFD100;
    color: #1A1A1A;
    font-size: 17px;
    font-weight: 800;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 14px rgba(255, 209, 0, 0.35);
}
.login-btn:hover {
    background: #e0b800;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(255, 209, 0, 0.45);
}
.login-btn:active { transform: translateY(0); }

/* ── Footer ── */
.card-footer-bar {
    background: #f3f4f6;
    padding: 14px 48px;
    text-align: center;
    font-size: 11.5px;
    color: #9ca3af;
    border-top: 3px solid #FFD100;
}
</style>

<script>
    // Auto-dismiss logout success alert after 3 seconds
    (function () {
        var a = document.getElementById('logoutAlert');
        if (!a) return;
        setTimeout(function () {
            a.style.opacity   = '0';
            a.style.transform = 'translateY(-6px)';
            setTimeout(function () { if (a.parentNode) a.remove(); }, 300);
        }, 3000);
    })();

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
