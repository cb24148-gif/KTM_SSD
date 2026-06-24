@extends('shared.admin.layout')

@section('title', 'Email Templates')
@section('page-title', 'Email Templates')

@section('breadcrumb')
    <li class="breadcrumb-item">Config</li>
    <li class="breadcrumb-item active">Email Templates</li>
@endsection

@section('content')

@include('shared.admin.config._subnav', ['active' => 'email'])

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-envelope me-2 text-primary"></i>Email Sender & Templates
            </div>
            <div class="card-body p-4">

                <form action="{{ route('admin.config.email.save') }}" method="POST">
                    @csrf

                    <div class="section-heading">Sender Information</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label">Sender Name <span class="text-danger">*</span></label>
                            <input type="text" name="email_sender_name" class="form-control @error('email_sender_name') is-invalid @enderror"
                                   value="{{ old('email_sender_name', $settings->get('email_sender_name')?->value ?? '') }}"
                                   placeholder="KTM eDOIS System" required>
                            @error('email_sender_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Sender Email <span class="text-danger">*</span></label>
                            <input type="email" name="email_sender_address" class="form-control @error('email_sender_address') is-invalid @enderror"
                                   value="{{ old('email_sender_address', $settings->get('email_sender_address')?->value ?? '') }}"
                                   placeholder="noreply@ktm.com.my" required>
                            @error('email_sender_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="section-heading">Notification Templates</div>
                    <p class="text-muted mb-3" style="font-size:.82rem;">
                        Use <code>{vendor_name}</code>, <code>{do_number}</code>, <code>{invoice_number}</code>, <code>{date}</code> as placeholders.
                    </p>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-truck me-1 text-warning"></i>Delivery Order Submitted - Email Body
                        </label>
                        <textarea name="email_do_submitted" class="form-control" rows="4"
                                  placeholder="Dear {vendor_name}, your Delivery Order {do_number} has been received...">{{ old('email_do_submitted', $settings->get('email_do_submitted')?->value ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-receipt me-1" style="color:#7c3aed;"></i>Invoice Submitted - Email Body
                        </label>
                        <textarea name="email_inv_submitted" class="form-control" rows="4"
                                  placeholder="Dear {vendor_name}, your Invoice {invoice_number} has been received...">{{ old('email_inv_submitted', $settings->get('email_inv_submitted')?->value ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-check-circle me-1 text-success"></i>Invoice Approved - Email Body
                        </label>
                        <textarea name="email_inv_approved" class="form-control" rows="4"
                                  placeholder="Dear {vendor_name}, your Invoice {invoice_number} has been approved for payment...">{{ old('email_inv_approved', $settings->get('email_inv_approved')?->value ?? '') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Templates
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
