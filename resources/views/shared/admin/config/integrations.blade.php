@extends('shared.admin.layout')

@section('title', 'Integrations')
@section('page-title', 'Integrations')

@section('breadcrumb')
    <li class="breadcrumb-item">Config</li>
    <li class="breadcrumb-item active">Integrations</li>
@endsection

@section('content')

@include('shared.admin.config._subnav', ['active' => 'integrations'])

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-plug me-2 text-primary"></i>SMTP & Oracle Integration
            </div>
            <div class="card-body p-4">

                <form action="{{ route('admin.config.integrations.save') }}" method="POST">
                    @csrf

                    {{-- SMTP --}}
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:40px;height:40px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-envelope-at text-primary" style="font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <div class="fw-bold">SMTP Mail Server</div>
                            <div class="text-muted" style="font-size:.78rem;">For sending system notification emails</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" name="smtp_host" class="form-control"
                                   value="{{ old('smtp_host', $settings->get('smtp_host')?->value ?? '') }}"
                                   placeholder="smtp.mailserver.com">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Port</label>
                            <input type="number" name="smtp_port" class="form-control @error('smtp_port') is-invalid @enderror"
                                   value="{{ old('smtp_port', $settings->get('smtp_port')?->value ?? 587) }}"
                                   placeholder="587">
                            @error('smtp_port')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Encryption</label>
                            <select name="smtp_encryption" class="form-select">
                                @foreach(['tls','ssl','none'] as $enc)
                                <option value="{{ $enc }}" {{ (old('smtp_encryption', $settings->get('smtp_encryption')?->value ?? 'tls') === $enc) ? 'selected' : '' }}>
                                    {{ strtoupper($enc) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" name="smtp_username" class="form-control"
                                   value="{{ old('smtp_username', $settings->get('smtp_username')?->value ?? '') }}"
                                   placeholder="mailer@ktm.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" name="smtp_password" class="form-control"
                                   value="{{ old('smtp_password', $settings->get('smtp_password')?->value ?? '') }}"
                                   placeholder="********">
                            <div class="form-text">Leave blank to keep existing password</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Oracle --}}
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:40px;height:40px;border-radius:8px;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-database" style="color:#c2410c; font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Oracle ERP Integration</div>
                            <div class="text-muted" style="font-size:.78rem;">Vendor Master Registry data source</div>
                        </div>
                    </div>

                    <div class="p-3 rounded mb-3" style="background:#fff7ed; border:1px solid #fed7aa;">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        <span style="font-size:.82rem; color:#92400e;">These credentials are used for read-only vendor master lookups. Contact your DBA before changing.</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label">Oracle Host</label>
                            <input type="text" name="oracle_host" class="form-control"
                                   value="{{ old('oracle_host', $settings->get('oracle_host')?->value ?? '') }}"
                                   placeholder="oracle.internal.ktm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Port</label>
                            <input type="number" name="oracle_port" class="form-control @error('oracle_port') is-invalid @enderror"
                                   value="{{ old('oracle_port', $settings->get('oracle_port')?->value ?? 1521) }}"
                                   placeholder="1521">
                            @error('oracle_port')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Service Name</label>
                            <input type="text" name="oracle_service" class="form-control"
                                   value="{{ old('oracle_service', $settings->get('oracle_service')?->value ?? '') }}"
                                   placeholder="ERPDB">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">DB Username</label>
                            <input type="text" name="oracle_username" class="form-control"
                                   value="{{ old('oracle_username', $settings->get('oracle_username')?->value ?? '') }}"
                                   placeholder="edois_reader">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Integration Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
