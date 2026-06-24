{{--
  Shared profile photo card — included by every role's profile page.
  Expects: $user (Customer model)
--}}
<div class="card mb-4">
    <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
        <i class="bi bi-person-circle text-primary" style="font-size:1rem;"></i>
        <span style="font-size:.9rem; font-weight:700;">Profile Picture</span>
    </div>
    <div class="card-body p-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
                 role="alert" id="profileSuccessAlert">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @error('profile_photo')
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror

        <div class="d-flex align-items-center gap-4 flex-wrap">

            {{-- Current photo or initial fallback --}}
            <div style="flex-shrink:0;">
                @if($user->profilePhotoUrl())
                    <img src="{{ $user->profilePhotoUrl() }}"
                         alt="Profile photo"
                         style="width:96px; height:96px; border-radius:50%; object-fit:cover;
                                border:3px solid #e5e7eb; box-shadow:0 2px 8px rgba(0,0,0,.1);">
                @else
                    <div style="width:96px; height:96px; border-radius:50%; background:#003087; color:#FFD100;
                                font-size:2.4rem; font-weight:800;
                                display:flex; align-items:center; justify-content:center;
                                border:3px solid #e5e7eb; box-shadow:0 2px 8px rgba(0,0,0,.1);">
                        {{ strtoupper(substr($user->username, 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Name / email + upload controls --}}
            <div class="flex-grow-1">
                <h5 class="fw-bold mb-1" style="color:#1a1a2e; font-size:1.05rem;">{{ $user->username }}</h5>
                <div class="text-muted mb-3" style="font-size:.85rem;">
                    {{ $user->email }}
                    <span class="badge ms-1" style="background:#003087; font-size:.7rem; font-weight:600; padding:3px 8px; border-radius:10px;">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    {{-- Upload / Change --}}
                    <form action="{{ route('profile.photo.update') }}" method="POST"
                          enctype="multipart/form-data" id="profilePhotoForm" style="display:inline;">
                        @csrf
                        <label class="btn btn-sm btn-outline-primary mb-0" style="cursor:pointer;">
                            <i class="bi bi-camera me-1"></i>
                            {{ $user->profile_photo_path ? 'Change Photo' : 'Upload Photo' }}
                            <input type="file" name="profile_photo"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   style="display:none;"
                                   onchange="document.getElementById('profilePhotoForm').submit()">
                        </label>
                    </form>

                    {{-- Remove (only if photo exists) --}}
                    @if($user->profile_photo_path)
                        <form action="{{ route('profile.photo.remove') }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Remove your profile picture?')">
                                <i class="bi bi-trash me-1"></i> Remove Photo
                            </button>
                        </form>
                    @endif

                </div>

                <div class="form-text mt-2" style="font-size:.78rem; color:#9ca3af;">
                    Accepted formats: JPG, PNG, WEBP. Maximum size: 2MB.
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var alert = document.getElementById('profileSuccessAlert');
    if (alert) {
        setTimeout(function () {
            try { bootstrap.Alert.getOrCreateInstance(alert).close(); }
            catch (e) { alert.style.display = 'none'; }
        }, 3000);
    }
});
</script>
