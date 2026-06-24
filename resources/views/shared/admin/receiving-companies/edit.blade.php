@extends('shared.admin.layout')

@section('title', 'Edit Receiving Company')
@section('page-title', 'Edit Receiving Company')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.receiving-companies.index') }}" class="text-decoration-none">Receiving Companies</a></li>
    <li class="breadcrumb-item active">Edit: {{ $company->company_name }}</li>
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

        <div class="card">
            <div class="card-header py-3 px-4 d-flex align-items-center gap-3">
                <div style="width:40px;height:40px;border-radius:8px;background:#003087;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">
                    {{ strtoupper(substr($company->company_name,0,2)) }}
                </div>
                <div>
                    <div class="fw-semibold">{{ $company->company_name }}</div>
                    <div style="font-size:.78rem;color:#6b7280;">ID #{{ $company->id }}</div>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.receiving-companies.update', $company->id) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="section-heading">Company Details</div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name"
                                   class="form-control @error('company_name') is-invalid @enderror"
                                   value="{{ old('company_name', $company->company_name) }}" required>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active"   {{ old('status', $company->status ?? 'active') === 'active'   ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $company->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Contact Person</label>
                            <input type="text" name="contact_person"
                                   class="form-control @error('contact_person') is-invalid @enderror"
                                   value="{{ old('contact_person', $company->contact_person) }}">
                            @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $company->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $company->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Address</label>
                        <textarea name="address" rows="3"
                                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $company->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('admin.receiving-companies.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3 border-danger border-opacity-50">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-semibold text-danger" style="font-size:.88rem;"><i class="bi bi-exclamation-triangle me-1"></i>Danger Zone</div>
                        <div class="text-muted" style="font-size:.8rem;">Delete this company. Existing DOs linked to it will lose their company reference.</div>
                    </div>
                    <form action="{{ route('admin.receiving-companies.destroy', $company->id) }}" method="POST"
                          onsubmit="return confirm('Delete {{ $company->company_name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
