@extends('layouts.app')

@section('title', 'Forgot Password - KTM eDOIS')

@section('content')
<div class="fp-page">

    <div class="chevron-bg" aria-hidden="true">
        <span class="chv chv-1"></span>
        <span class="chv chv-2"></span>
    </div>

    <div class="fp-card">

        <div class="card-header-bar">
            <div class="header-inner">
                <div class="back-btn-wrap">
                    <a href="{{ route('login') }}" class="back-btn" aria-label="Back to login">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    </a>
                </div>
                <img src="{{ asset('images/ktmb-logo-transparent.png') }}" alt="KTM" class="header-logo-img">
                <div>
                    <h1 class="brand-title">KTM eDOIS</h1>
                    <p class="brand-sub">Reset your password</p>
                </div>
            </div>
            <div class="yellow-stripe" aria-hidden="true"></div>
        </div>

        <div class="card-body-area">

            @if (session('success'))
                <div class="alert-box alert-success-box">
                    <span class="alert-icon">&#10003;</span>
                    <div>{{ session('success') }}</div>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-error">
                    <span class="alert-icon">&#9888;</span>
                    <div>
                        <strong>Error</strong>
                        @foreach ($errors->all() as $error)
                            <div class="alert-msg">{{ $error }}</div>
                        @endforeach
                    </div>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            <p class="fp-desc">Enter the email address linked to your account and we will send you a password reset link.</p>

            <form method="POST" action="{{ route('auth.reset-password.submit') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               placeholder="Enter your email address"
                               value="{{ old('email') }}"
                               class="field-input @error('email') input-error @enderror"
                               required autofocus>
                    </div>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    <span>Send Reset Link</span>
                </button>
            </form>

            <div class="help-note">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>Didn't receive the email? Check your spam folder or contact support.</span>
            </div>
        </div>

        <div class="card-footer-bar">
            &copy; 2026 Keretapi Tanah Melayu Berhad. All rights reserved.
        </div>
    </div>
</div>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body { background: #0a1628 !important; }

.fp-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0a1628;
    background-image:
        radial-gradient(ellipse at 15% 60%, rgba(0, 48, 135, 0.45) 0%, transparent 55%),
        radial-gradient(ellipse at 85% 15%, rgba(255, 209, 0, 0.07) 0%, transparent 50%);
    padding: 24px;
    position: relative;
    overflow: hidden;
}

.chevron-bg { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
.chv { position: absolute; display: block; top: 0; bottom: 0; transform: skewX(-14deg); }
.chv-1 { left: 14%;  width: 3px; background: rgba(255, 209, 0, 0.06); }
.chv-2 { right: 16%; width: 4px; background: rgba(0, 48, 135, 0.25); }

.fp-card {
    width: 100%;
    max-width: 430px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 30px 70px rgba(0,0,0,0.55), 0 0 0 1px rgba(255,209,0,0.12);
    position: relative;
    z-index: 1;
}

.card-header-bar {
    background: #003087;
    padding: 26px 32px 0;
}
.header-inner {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
}
.back-btn-wrap { flex-shrink: 0; }
.header-logo-img {
    height: 40px;
    width: auto;
    display: block;
    object-fit: contain;
    flex-shrink: 0;
}
.back-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px; height: 38px;
    border-radius: 8px;
    background: rgba(255,255,255,0.12);
    color: #fff;
    text-decoration: none;
    transition: background 0.2s;
}
.back-btn:hover { background: rgba(255,255,255,0.22); }
.brand-title {
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    letter-spacing: 0.4px;
    line-height: 1.1;
}
.brand-sub {
    font-size: 11.5px;
    color: rgba(255,255,255,0.70);
    margin-top: 3px;
}
.yellow-stripe {
    height: 6px;
    background: linear-gradient(90deg, #FFD100 0%, #FFD100 65%, #e0b800 100%);
    margin: 0 -32px;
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

.card-body-area {
    background: #ffffff;
    padding: 30px 32px 26px;
}

.fp-desc {
    font-size: 13.5px;
    color: #4b5563;
    margin-bottom: 22px;
    line-height: 1.55;
}

.alert-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13.5px;
}
.alert-error       { background: #fff5f5; border: 1px solid #fca5a5; color: #991b1b; }
.alert-success-box { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
.alert-icon   { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.alert-msg    { margin-top: 2px; }
.alert-close  { margin-left: auto; background: none; border: none; cursor: pointer; font-size: 18px; opacity: 0.5; line-height: 1; flex-shrink: 0; }
.alert-close:hover { opacity: 1; }

.field-group  { margin-bottom: 20px; }
.field-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #1A1A1A;
    margin-bottom: 7px;
}
.input-wrap { position: relative; display: flex; align-items: center; }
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
    padding: 11px 16px 11px 38px;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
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
.field-error { display: block; margin-top: 5px; font-size: 12px; color: #dc2626; }

.submit-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px;
    background: #FFD100;
    color: #1A1A1A;
    font-size: 15px;
    font-weight: 800;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    letter-spacing: 0.4px;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 14px rgba(255, 209, 0, 0.35);
    margin-bottom: 18px;
}
.submit-btn:hover {
    background: #e0b800;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(255, 209, 0, 0.45);
}
.submit-btn:active { transform: translateY(0); }

.help-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 12px 14px;
    background: #fffbeb;
    border: 1px solid rgba(255, 209, 0, 0.4);
    border-left: 3px solid #FFD100;
    border-radius: 7px;
    font-size: 12.5px;
    color: #78716c;
    line-height: 1.5;
}
.help-note svg { flex-shrink: 0; margin-top: 1px; color: #a16207; }

.card-footer-bar {
    background: #f3f4f6;
    padding: 14px 32px;
    text-align: center;
    font-size: 11.5px;
    color: #9ca3af;
    border-top: 3px solid #FFD100;
}
</style>
@endsection
