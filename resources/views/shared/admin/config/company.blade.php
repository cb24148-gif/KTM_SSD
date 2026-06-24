@extends('shared.admin.layout')

@section('title', 'Company Information')
@section('page-title', 'Company Information')

@section('breadcrumb')
    <li class="breadcrumb-item">Config</li>
    <li class="breadcrumb-item active">Company Info</li>
@endsection

@section('content')

@include('shared.admin.config._subnav', ['active' => 'company'])

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-building me-2 text-primary"></i>Company Information
            </div>
            <div class="card-body p-4">

                <form action="{{ route('admin.config.company.save') }}" method="POST">
                    @csrf

                    <div class="section-heading">Basic Details</div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                                   value="{{ old('company_name', $settings->get('company_name')?->value ?? '') }}"
                                   placeholder="KTM Berhad" required>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registration Number</label>
                            <input type="text" name="company_reg_no" class="form-control"
                                   value="{{ old('company_reg_no', $settings->get('company_reg_no')?->value ?? '') }}"
                                   placeholder="123456-X">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Company Address</label>
                        <textarea name="company_address" class="form-control" rows="3"
                                  placeholder="Street address, city, state, postcode">{{ old('company_address', $settings->get('company_address')?->value ?? '') }}</textarea>
                    </div>

                    <div class="section-heading mt-3">Contact</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="company_phone" class="form-control"
                                   value="{{ old('company_phone', $settings->get('company_phone')?->value ?? '') }}"
                                   placeholder="+60 3-XXXX XXXX">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="company_email" class="form-control @error('company_email') is-invalid @enderror"
                                   value="{{ old('company_email', $settings->get('company_email')?->value ?? '') }}"
                                   placeholder="info@company.com" required>
                            @error('company_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Website</label>
                            <input type="url" name="company_website" class="form-control"
                                   value="{{ old('company_website', $settings->get('company_website')?->value ?? '') }}"
                                   placeholder="https://www.company.com">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Company Info
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
