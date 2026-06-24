@extends('layouts.app')
@section('title', 'Submit Delivery Order — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'do.submit'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-send-fill"></i> Submit Delivery Order
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.do.index') }}">DO List</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.do.show', $do->do_id) }}">{{ $do->do_number }}</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Submit</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            {{-- Step Progress --}}
            <div class="step-progress">
                <div class="sp-step sp-done">
                    <div class="sp-num"><i class="bi bi-check-lg"></i></div>
                    <div class="sp-body">
                        <div class="sp-label">Create DO</div>
                        <div class="sp-sub">{{ $do->do_number }}</div>
                    </div>
                </div>
                <div class="sp-line sp-line-done"></div>
                <div class="sp-step sp-active">
                    <div class="sp-num">2</div>
                    <div class="sp-body">
                        <div class="sp-label">Upload &amp; Submit</div>
                        <div class="sp-sub">Upload DO document</div>
                    </div>
                </div>
            </div>

            {{-- Flash --}}
            @if ($errors->any())
            <div class="flash flash-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('vendor.do.submit.store', $do->do_id) }}" enctype="multipart/form-data" id="submitDoForm">
                @csrf
                <input type="hidden" name="action" id="actionField" value="submit">

                <div class="submit-layout">

                    {{-- LEFT: DO Info + Proof (read-only) --}}
                    <div>

                        {{-- DO Details (read-only) --}}
                        <div class="detail-card">
                            <div class="detail-card-header">
                                <i class="bi bi-file-earmark-text"></i> Delivery Order Details
                            </div>
                            <div class="detail-grid">
                                <div class="dg-field">
                                    <label>DO Number</label>
                                    <div class="dg-value mono">{{ $do->do_number }}</div>
                                </div>
                                <div class="dg-field">
                                    <label>PO Number</label>
                                    <div class="dg-value mono">{{ $do->po_number }}</div>
                                </div>
                                <div class="dg-field">
                                    <label>Supplier</label>
                                    <div class="dg-value">{{ $vendor?->supplier_name ?? session('username') }}</div>
                                </div>
                                <div class="dg-field">
                                    <label>Current Status</label>
                                    <div>
                                        <span class="status-chip status-{{ $do->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $do->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- RIGHT: Upload + Company + Actions --}}
                    <div>

                        {{-- Print hint --}}
                        <div class="print-hint-card">
                            <i class="bi bi-printer-fill" style="font-size:22px;color:#003087;flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:700;font-size:13.5px;color:#1A1A1A;">Print your DO first</div>
                                <div style="font-size:12.5px;color:#6b7280;margin-top:3px;">
                                    Print the Delivery Order, have it signed/stamped, then upload the signed document below.
                                </div>
                                <a href="{{ route('vendor.do.print', $do->do_id) }}" target="_blank"
                                   class="doc-btn view-doc" style="margin-top:8px;display:inline-flex;">
                                    <i class="bi bi-printer"></i> Print Delivery Order
                                </a>
                            </div>
                        </div>

                        {{-- Upload Signed DO Document --}}
                        <div class="detail-card">
                            <div class="detail-card-header">
                                <i class="bi bi-file-earmark-arrow-up"></i> Upload Signed DO Document
                                @if(!$do->do_link)<span style="color:#dc2626;margin-left:4px;">*</span>@endif
                            </div>
                            <div style="padding:20px 22px;">

                                @if($do->do_link)
                                <div class="existing-doc-notice">
                                    <i class="bi bi-check-circle-fill" style="color:#059669;font-size:16px;flex-shrink:0;"></i>
                                    <div>
                                        <div style="font-size:13px;font-weight:700;color:#166534;">DO document already uploaded</div>
                                        <a href="{{ asset('storage/' . $do->do_link) }}" target="_blank"
                                           style="font-size:12px;color:#059669;text-decoration:none;">
                                            <i class="bi bi-eye"></i> View current document
                                        </a>
                                    </div>
                                    <span style="font-size:11px;color:#9ca3af;margin-left:auto;">Upload a new file to replace</span>
                                </div>
                                @endif

                                <label class="field-label" style="{{ $do->do_link ? 'margin-top:14px;' : '' }}">
                                    {{ $do->do_link ? 'Replace Signed DO Document' : 'Upload Signed DO Document' }}
                                    @if(!$do->do_link)<span style="color:#dc2626"> *</span>@endif
                                </label>
                                <div class="upload-zone" id="doUploadZone"
                                     onclick="document.getElementById('doDocumentInput').click()">
                                    <i class="bi bi-cloud-arrow-up" id="doUploadIcon" style="font-size:32px;color:#9ca3af;"></i>
                                    <div id="doUploadLabel" style="font-size:13.5px;color:#6b7280;margin-top:8px;font-weight:600;">
                                        Click to select file
                                    </div>
                                    <div style="font-size:11.5px;color:#9ca3af;margin-top:4px;">PDF, JPG, JPEG, PNG — max 10 MB</div>
                                    <div id="doFileNameDisplay" style="display:none;margin-top:10px;padding:8px 16px;background:#f0f4ff;border-radius:6px;font-size:12.5px;color:#003087;font-weight:700;"></div>
                                </div>
                                <input type="file" name="do_document" id="doDocumentInput"
                                       accept=".pdf,.jpg,.jpeg,.png" style="display:none;"
                                       onchange="onFileSelect(this,'doUploadZone','doUploadIcon','doUploadLabel','doFileNameDisplay')">
                                @error('do_document')
                                    <div class="field-msg-error">{{ $message }}</div>
                                @enderror
                                <div class="field-hint">
                                    The signed or stamped Delivery Order document for KTMB review.
                                    Required when submitting — may be skipped when saving as draft.
                                </div>
                            </div>
                        </div>

                        {{-- Upload Proof of Delivery --}}
                        <div class="detail-card">
                            <div class="detail-card-header">
                                <i class="bi bi-upload"></i> Upload Proof of Delivery
                                @if(!$do->proof_link)<span style="color:#dc2626;margin-left:4px;">*</span>@endif
                            </div>
                            <div style="padding:20px 22px;">

                                @if($do->proof_link)
                                <div class="existing-doc-notice">
                                    <i class="bi bi-check-circle-fill" style="color:#059669;font-size:16px;flex-shrink:0;"></i>
                                    <div>
                                        <div style="font-size:13px;font-weight:700;color:#166534;">Proof of Delivery already uploaded</div>
                                        <a href="{{ asset('storage/' . $do->proof_link) }}" target="_blank"
                                           style="font-size:12px;color:#059669;text-decoration:none;">
                                            <i class="bi bi-eye"></i> View current document
                                        </a>
                                    </div>
                                    <span style="font-size:11px;color:#9ca3af;margin-left:auto;">Upload a new file to replace</span>
                                </div>
                                @endif

                                <label class="field-label" style="{{ $do->proof_link ? 'margin-top:14px;' : '' }}">
                                    {{ $do->proof_link ? 'Replace Proof of Delivery' : 'Upload Proof of Delivery' }}
                                    @if(!$do->proof_link)<span style="color:#dc2626"> *</span>@endif
                                </label>
                                <div class="upload-zone" id="proofUploadZone"
                                     onclick="document.getElementById('proofInput').click()">
                                    <i class="bi bi-cloud-arrow-up" id="proofUploadIcon" style="font-size:32px;color:#9ca3af;"></i>
                                    <div id="proofUploadLabel" style="font-size:13.5px;color:#6b7280;margin-top:8px;font-weight:600;">
                                        Click to select file
                                    </div>
                                    <div style="font-size:11.5px;color:#9ca3af;margin-top:4px;">PDF, JPG, JPEG, PNG — max 10 MB</div>
                                    <div id="proofFileNameDisplay" style="display:none;margin-top:10px;padding:8px 16px;background:#f0f4ff;border-radius:6px;font-size:12.5px;color:#003087;font-weight:700;"></div>
                                </div>
                                <input type="file" name="proof_of_delivery" id="proofInput"
                                       accept=".pdf,.jpg,.jpeg,.png" style="display:none;"
                                       onchange="onFileSelect(this,'proofUploadZone','proofUploadIcon','proofUploadLabel','proofFileNameDisplay')">
                                @error('proof_of_delivery')
                                    <div class="field-msg-error">{{ $message }}</div>
                                @enderror
                                <div class="field-hint">
                                    Upload the delivery acknowledgment receipt, signed delivery slip, receiving photo, or other evidence confirming the delivery was received.
                                    Required when submitting — may be skipped when saving as draft.
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="actions-bar">
                            <button type="button" class="btn-primary-act" onclick="doAction('submit')">
                                <i class="bi bi-send-fill"></i> Submit DO
                            </button>
                            <button type="button" class="btn-secondary-act" onclick="doAction('draft')">
                                <i class="bi bi-floppy"></i> Save as Draft
                            </button>
                            <a href="{{ route('vendor.do.show', $do->do_id) }}" class="btn-ghost-act">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                        </div>

                        {{-- Submission note --}}
                        <div class="submit-note">
                            <i class="bi bi-info-circle" style="color:#003087;flex-shrink:0;"></i>
                            <div>
                                <strong>On submission:</strong> Your DO will be sent to KTMB for review.
                                You will be notified of the outcome. Once submitted, you cannot edit this DO.
                            </div>
                        </div>

                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

<style>
.step-progress {
    display: flex; align-items: center;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 12px;
    padding: 16px 24px; margin-bottom: 24px;
    box-shadow: 0 2px 6px rgba(0,0,0,.04);
}
.sp-step { display: flex; align-items: center; gap: 12px; }
.sp-num {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 800; flex-shrink: 0;
}
.sp-active .sp-num  { background: #003087; color: #FFD100; }
.sp-done .sp-num    { background: #059669; color: #fff; font-size: 16px; }
.sp-inactive .sp-num { background: #f3f4f6; color: #9ca3af; }
.sp-label { font-size: 13.5px; font-weight: 700; }
.sp-sub   { font-size: 11.5px; color: #9ca3af; }
.sp-active .sp-label  { color: #003087; }
.sp-done .sp-label    { color: #059669; }
.sp-inactive .sp-label { color: #9ca3af; }
.sp-line      { flex: 1; height: 2px; background: #e5e7eb; margin: 0 20px; }
.sp-line-done { background: #059669; }

.flash {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px;
}
.flash-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.flash-error > i { font-size: 17px; margin-top: 2px; flex-shrink: 0; }

.submit-layout {
    display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: flex-start;
}
@media (max-width:860px) { .submit-layout { grid-template-columns: 1fr; } }

.detail-card {
    background: #fff; border-radius: 12px; border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,.05); overflow: hidden; margin-bottom: 16px;
}
.detail-card-header {
    display: flex; align-items: center; gap: 8px;
    padding: 14px 20px; border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px; font-weight: 700; color: #1A1A1A; background: #fafafa;
}
.detail-card-header i { color: #003087; font-size: 16px; }
.readonly-badge {
    margin-left: auto; font-size: 11px; font-weight: 700;
    background: #f3f4f6; color: #6b7280; padding: 2px 8px; border-radius: 20px;
}

.detail-grid {
    padding: 20px 22px; display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px;
}
.dg-field { display: flex; flex-direction: column; gap: 4px; }
.dg-field label { font-size: 11px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .6px; }
.dg-value { font-size: 14px; color: #1A1A1A; font-weight: 500; }
.dg-value.mono { font-family: 'Courier New', monospace; font-weight: 700; color: #003087; }

.status-chip {
    display: inline-block; padding: 3px 12px; border-radius: 20px;
    font-size: 12px; font-weight: 700; text-transform: capitalize;
}
.status-draft        { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.status-submitted    { background: #eff6ff; color: #003087; border: 1px solid #bfdbfe; }
.status-under_review { background: #faf5ff; color: #7c3aed; border: 1px solid #e9d5ff; }
.status-approved     { background: #f0fdf4; color: #059669; border: 1px solid #bbf7d0; }
.status-rejected     { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

.pdf-preview-row {
    display: flex; align-items: center; gap: 14px;
    background: #fef2f2; padding: 14px 16px; border-radius: 8px;
}

.print-hint-card {
    display: flex; align-items: flex-start; gap: 14px;
    background: #f0f4ff; border: 1px solid #c7d2fe; border-radius: 12px;
    padding: 16px 18px; margin-bottom: 16px;
}

.existing-doc-notice {
    display: flex; align-items: center; gap: 10px;
    background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;
    padding: 10px 14px; margin-bottom: 12px;
}

.upload-zone {
    border: 2px dashed #d1d5db; border-radius: 10px;
    padding: 28px 20px; text-align: center; cursor: pointer;
    transition: border-color .15s, background .15s;
}
.upload-zone:hover { border-color: #003087; background: #f8faff; }
.upload-zone.has-file { border-color: #059669; background: #f0fdf4; }

.field-label { display: block; font-size: 12.5px; font-weight: 700; color: #374151; margin-bottom: 6px; }
.field-input {
    width: 100%; padding: 9px 13px; border: 1.5px solid #d1d5db; border-radius: 8px;
    font-size: 13.5px; color: #1A1A1A; background: #fff; outline: none;
    transition: border .15s; box-sizing: border-box;
}
.field-input:focus { border-color: #003087; }
.field-error { border-color: #dc2626 !important; }
.field-msg-error { font-size: 12px; color: #dc2626; margin-top: 4px; }
.field-hint { font-size: 11.5px; color: #9ca3af; margin-top: 4px; }

.doc-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 14px; border-radius: 7px;
    font-size: 12.5px; font-weight: 700; text-decoration: none; transition: all .15s;
}
.view-proof { background: #f0fdf4; color: #059669; }
.view-proof:hover { background: #059669; color: #fff; }
.view-doc   { background: #eff6ff; color: #003087; }
.view-doc:hover { background: #003087; color: #fff; }

.actions-bar {
    display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 12px;
    padding: 16px 20px; box-shadow: 0 2px 6px rgba(0,0,0,.04); margin-bottom: 16px;
}
.btn-primary-act {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 22px; border-radius: 8px; background: #003087; color: #FFD100;
    font-size: 13.5px; font-weight: 800; border: none; cursor: pointer; transition: background .15s;
}
.btn-primary-act:hover { background: #002060; }
.btn-secondary-act {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 22px; border-radius: 8px; background: #fffbeb; color: #b45309;
    font-size: 13.5px; font-weight: 700; border: 1px solid #fde68a; cursor: pointer; transition: all .15s;
}
.btn-secondary-act:hover { background: #fde68a; }
.btn-ghost-act {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 22px; border-radius: 8px; background: #f3f4f6; color: #374151;
    font-size: 13.5px; font-weight: 700; border: 1px solid #e5e7eb; text-decoration: none; transition: background .15s;
}
.btn-ghost-act:hover { background: #e5e7eb; }

.submit-note {
    display: flex; align-items: flex-start; gap: 10px;
    background: #f0f4ff; border: 1px solid #c7d2fe; border-radius: 10px;
    padding: 14px 16px; font-size: 12.5px; color: #374151; line-height: 1.6;
}
</style>

<script>
function onFileSelect(input, zoneId, iconId, labelId, fnameId) {
    const zone  = document.getElementById(zoneId);
    const icon  = document.getElementById(iconId);
    const label = document.getElementById(labelId);
    const fname = document.getElementById(fnameId);

    if (input.files && input.files[0]) {
        const file = input.files[0];
        zone.classList.add('has-file');
        icon.className = 'bi bi-file-earmark-check';
        icon.style.color = '#059669';
        label.textContent = 'File selected';
        fname.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        fname.style.display = 'block';
    } else {
        zone.classList.remove('has-file');
        icon.className = 'bi bi-cloud-arrow-up';
        icon.style.color = '#9ca3af';
        label.textContent = 'Click to select file';
        fname.style.display = 'none';
    }
}

let _submitting = false;
function doAction(action) {
    if (_submitting) return;
    _submitting = true;
    document.getElementById('actionField').value = action;
    document.querySelectorAll('.btn-primary-act, .btn-secondary-act').forEach(function(b) {
        b.disabled = true;
        b.style.opacity = '0.65';
        b.style.cursor  = 'not-allowed';
    });
    document.getElementById('submitDoForm').submit();
}
</script>
@endsection
