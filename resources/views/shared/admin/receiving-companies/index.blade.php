@extends('shared.admin.layout')

@section('title', 'Receiving Companies')
@section('page-title', 'Receiving Companies')

@section('breadcrumb')
    <li class="breadcrumb-item active">Receiving Companies</li>
@endsection

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.receiving-companies.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Company
    </a>
</div>

<div class="card">
    <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
        <span><i class="bi bi-buildings me-2 text-primary"></i>Companies ({{ $companies->count() }})</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">#</th>
                    <th>Company Name</th>
                    <th>Contact Person</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                <tr>
                    <td class="px-4 text-muted" style="font-size:.78rem;">{{ $company->id }}</td>
                    <td>
                        <div class="fw-semibold" style="font-size:.88rem;">{{ $company->company_name }}</div>
                    </td>
                    <td style="font-size:.83rem;">{{ $company->contact_person ?? '-' }}</td>
                    <td style="font-size:.82rem;">{{ $company->email ?? '-' }}</td>
                    <td style="font-size:.82rem;">{{ $company->phone ?? '-' }}</td>
                    <td style="font-size:.8rem;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        {{ $company->address ?? '-' }}
                    </td>
                    <td>
                        @php $st = $company->status ?? 'active'; @endphp
                        @if($st === 'active')
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.72rem;">Active</span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.72rem;">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end px-4">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.receiving-companies.edit', $company->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.receiving-companies.destroy', $company->id) }}" method="POST"
                                  onsubmit="return confirm('Delete {{ $company->company_name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-buildings display-6 d-block mb-2"></i>
                        No receiving companies yet.
                        <a href="{{ route('admin.receiving-companies.create') }}">Add the first one</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
