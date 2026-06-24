@extends('layouts.app')
@section('title', 'Submit PO — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'po.create'])
    <div class="v-main" style="background-image:linear-gradient(rgba(245,248,252,0.91),rgba(245,248,252,0.94)),url('{{ asset('images/ktm-train.jpg') }}');background-size:cover;background-position:center;background-attachment:fixed;">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-file-earmark-plus"></i> Submit PO</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.po.index') }}">My PO Submissions</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Submit PO</span>
                </div>
            </div>
        </div>

        <div class="v-content">
        <div style="max-width:680px;margin:0 auto;">

            {{-- Vendor bar --}}
            @if($vendor)
            <div class="page-vendor-bar">
                <i class="bi bi-building"></i>
                <span class="pv-name">{{ $vendor->supplier_name }}</span>
                <span class="pv-dot">·</span>
                <span class="pv-num">{{ $vendor->vendor_number }}</span>
                <span class="pv-pill {{ $vendor->isActive() ? 'pv-active' : 'pv-inactive' }}">{{ ucfirst($vendor->status) }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="do-alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    @foreach($errors->all() as $e)
                        <div class="do-alert-item">{{ $e }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Info banner --}}
            <div class="info-banner">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>How this works</strong>
                    <p>Upload your Purchase Order document here. KTMB will review it and generate an approved PO Number. Once approved, you can select that PO Number in the Submit DO page to create a Delivery Order.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('vendor.po.store') }}" enctype="multipart/form-data" id="docForm">
                @csrf

                {{-- PO Details card --}}
                <div class="fscard">
                    <div class="fscard-header">
                        <div class="fscard-icon" style="background:#003087;">
                            <i class="bi bi-file-earmark-text" style="color:#FFD100;"></i>
                        </div>
                        <span>PO Details</span>
                    </div>
                    <div class="fscard-body">

                        {{-- Title / PO Description --}}
                        <div class="field-group">
                            <label class="field-label" for="docTitle">
                                Your PO Number / Description
                                <span class="field-optional">(optional)</span>
                            </label>
                            <input type="text"
                                   name="title"
                                   id="docTitle"
                                   class="field-input {{ $errors->has('title') ? 'input-error' : '' }}"
                                   value="{{ old('title') }}"
                                   placeholder="e.g. PO-2026-00123 or Contract Supply Agreement"
                                   maxlength="200">
                            @error('title')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                            <span class="field-hint">Enter your PO number or description. KTMB will generate an official PO Number upon approval.</span>
                        </div>

                        {{-- File upload --}}
                        <div class="field-group">
                            <label class="field-label">
                                PO Document File <span class="req">*</span>
                            </label>
                            <div class="upload-zone {{ $errors->has('document') ? 'upload-zone-error' : '' }}" id="docZone">
                                <input type="file" name="document" id="docFile"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       class="upload-input">
                                <div class="upload-ui" id="docUI">
                                    <i class="bi bi-cloud-upload"></i>
                                    <p>Click to upload PO document</p>
                                    <small>PDF, JPG, PNG · max 10 MB</small>
                                </div>
                                <div class="upload-selected" id="docSelected" style="display:none;">
                                    <i class="bi bi-file-earmark-check" style="color:#059669;font-size:18px;flex-shrink:0;"></i>
                                    <span id="docFileName" style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12.5px;"></span>
                                    <button type="button" onclick="clearDoc()" class="clear-file">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>
                            @error('document')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                            <span class="field-hint">Upload a scan or PDF of your Purchase Order document.</span>
                        </div>

                        {{-- Notes --}}
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label" for="docNotes">
                                Notes
                                <span class="field-optional">(optional)</span>
                            </label>
                            <textarea name="notes"
                                      id="docNotes"
                                      class="field-input field-textarea {{ $errors->has('notes') ? 'input-error' : '' }}"
                                      placeholder="Any additional information for the KTMB reviewer…"
                                      maxlength="1000">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span class="field-hint">Optional. Max 1,000 characters.</span>
                                <span class="char-count" id="charCount">0 / 1000</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Action bar --}}
                <div class="do-action-bar">
                    <a href="{{ route('vendor.po.index') }}" class="btn-cancel">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn-submit-do" id="submitDocBtn">
                        <i class="bi bi-upload"></i> Submit PO
                    </button>
                </div>

            </form>

            {{-- Workflow info --}}
            <div class="do-workflow-section" style="margin-top:20px;">
                <div class="wf-section-header">
                    <i class="bi bi-diagram-3"></i>
                    <span>PO Submission Workflow</span>
                </div>
                <div class="do-workflow-track">
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-upload"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Uploaded</div>
                            <div class="wf-desc">PO submitted to KTMB</div>
                        </div>
                    </div>
                    <div class="wf-connector"></div>
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-search"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Under Review</div>
                            <div class="wf-desc">KTMB reviewing PO</div>
                        </div>
                    </div>
                    <div class="wf-connector"></div>
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-check-circle"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Approved</div>
                            <div class="wf-desc">PO Number assigned</div>
                        </div>
                    </div>
                    <div class="wf-connector"></div>
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-truck"></i></div>
                        <div class="wf-step-body">
                            <div class="wf-label">Submit DO</div>
                            <div class="wf-desc">Select PO Number to create DO</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </div>
</div>

<style>
.v-topbar { height:auto;min-height:64px;padding:10px 28px;align-items:center; }
.v-topbar-left { display:flex;flex-direction:column;gap:3px; }

.page-vendor-bar { display:flex;align-items:center;gap:10px;padding:10px 18px;margin-bottom:18px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;font-size:13px;color:#374151;box-shadow:0 1px 4px rgba(0,0,0,.04); }
.page-vendor-bar>i { color:#003087;font-size:15px;flex-shrink:0; }
.pv-name { font-weight:700;color:#1A1A1A; }
.pv-dot { color:#d1d5db; }
.pv-num { font-family:'Courier New',monospace;font-size:12.5px;color:#6b7280; }
.pv-pill { margin-left:auto;display:inline-flex;align-items:center;padding:3px 12px;border-radius:20px;font-size:11.5px;font-weight:700; }
.pv-active { background:#dcfce7;color:#166534; }
.pv-inactive { background:#fee2e2;color:#991b1b; }

.info-banner { display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-radius:10px;margin-bottom:20px;background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;font-size:13px; }
.info-banner i { font-size:17px;flex-shrink:0;margin-top:1px; }
.info-banner strong { display:block;margin-bottom:4px;font-weight:700; }
.info-banner p { margin:0;opacity:.85;line-height:1.5; }

.do-alert { display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-radius:10px;margin-bottom:20px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13px; }
.do-alert i { font-size:17px;flex-shrink:0;margin-top:1px; }
.do-alert strong { display:block;margin-bottom:4px;font-weight:700; }
.do-alert-item { margin-top:3px; }

.fscard { width:100%;background:#fff;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 2px 8px rgba(0,0,0,.04);overflow:hidden;margin-bottom:18px;box-sizing:border-box; }
.fscard-header { display:flex;align-items:center;gap:10px;padding:13px 20px;border-bottom:1px solid #f3f4f6;background:#fafafa;font-size:13.5px;font-weight:700;color:#1A1A1A; }
.fscard-icon { width:28px;height:28px;border-radius:7px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:15px;color:#003087;flex-shrink:0; }
.fscard-body { padding:20px 22px 22px; }

.field-group { margin-bottom:20px; }
.field-label { display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:7px; }
.req { color:#dc2626; }
.field-optional { font-size:11px;color:#9ca3af;font-weight:500;margin-left:4px; }
.field-input { width:100%;height:44px;padding:10px 12px;border:1.5px solid #d1d5db;border-radius:8px;font-size:14px;color:#1A1A1A;background:#fff;transition:border-color .18s,box-shadow .18s;outline:none;box-sizing:border-box;font-family:inherit; }
.field-input:focus { border-color:#003087;box-shadow:0 0 0 3px rgba(0,48,135,.09); }
.field-input.input-error { border-color:#dc2626; }
.field-textarea { height:110px;min-height:110px;resize:vertical;line-height:1.55; }
.field-hint { font-size:11.5px;color:#9ca3af;margin-top:5px;display:block; }
.field-error { font-size:12px;color:#dc2626;margin-top:4px;display:block;font-weight:600; }
.char-count { font-size:11.5px;color:#9ca3af;margin-top:5px; }

.upload-zone { height:140px;border:2px dashed #d1d5db;border-radius:10px;cursor:pointer;position:relative;transition:border-color .18s,background .18s;background:#fafafa;box-sizing:border-box; }
.upload-zone:not(.upload-zone-error):hover,.upload-zone:focus-within { border-color:#003087;background:#f0f4ff; }
.upload-zone-error { border-color:#dc2626; }
.upload-input { position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;z-index:1; }
.upload-ui { display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;height:100%;padding:0 14px;text-align:center;pointer-events:none; }
.upload-ui>i { font-size:28px;color:#9ca3af; }
.upload-ui>p { font-size:13px;color:#374151;font-weight:600;margin:0; }
.upload-ui>small { font-size:11px;color:#9ca3af; }
.upload-selected { display:flex;align-items:center;gap:10px;padding:0 14px;height:100%;font-size:13px;color:#374151;font-weight:600; }
.clear-file { background:none;border:none;cursor:pointer;color:#9ca3af;font-size:18px;display:flex;align-items:center;padding:0;flex-shrink:0;z-index:2;position:relative; }
.clear-file:hover { color:#dc2626; }

.do-action-bar { display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 22px;width:100%;box-sizing:border-box;background:#fff;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 2px 8px rgba(0,0,0,.04); }
.btn-cancel { display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:8px;font-size:13.5px;font-weight:700;background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;text-decoration:none;transition:background .18s; }
.btn-cancel:hover { background:#e5e7eb;color:#374151; }
.btn-submit-do { display:inline-flex;align-items:center;gap:6px;padding:10px 22px;border-radius:8px;font-size:13.5px;font-weight:700;background:#003087;color:#fff;border:none;cursor:pointer;font-family:inherit;transition:background .18s; }
.btn-submit-do:hover:not(:disabled) { background:#FFD100;color:#1A1A1A; }
.btn-submit-do:disabled { opacity:.45;cursor:not-allowed; }

.do-workflow-section { width:100%;box-sizing:border-box;background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.04);overflow:hidden; }
.wf-section-header { display:flex;align-items:center;gap:8px;padding:13px 20px;border-bottom:1px solid #f3f4f6;background:#fafafa;font-size:13.5px;font-weight:700;color:#1A1A1A; }
.wf-section-header>i { color:#003087;font-size:16px;flex-shrink:0; }
.do-workflow-track { display:flex;align-items:flex-start;padding:24px 28px 22px; }
.wf-step { flex:1;display:flex;flex-direction:column;align-items:center;text-align:center;min-width:0; }
.wf-dot { width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:10px;flex-shrink:0;background:#f3f4f6;color:#9ca3af;border:2px dashed #e5e7eb; }
.wf-label { font-size:12px;font-weight:700;color:#9ca3af;line-height:1.3;padding:0 4px; }
.wf-desc { font-size:10.5px;color:#b5bec9;line-height:1.4;max-width:90px;padding:0 4px; }
.wf-connector { flex-shrink:0;width:30px;min-width:10px;height:2px;background:#e5e7eb;align-self:flex-start;margin-top:19px; }
</style>

<script>
var docInput = document.getElementById('docFile');
if (docInput) {
    docInput.addEventListener('change', function() {
        if (this.files.length) {
            document.getElementById('docUI').style.display      = 'none';
            document.getElementById('docSelected').style.display = 'flex';
            document.getElementById('docFileName').textContent   = this.files[0].name;
        }
    });
}
function clearDoc() {
    document.getElementById('docFile').value = '';
    document.getElementById('docUI').style.display      = 'flex';
    document.getElementById('docSelected').style.display = 'none';
}

var textarea  = document.getElementById('docNotes');
var charCount = document.getElementById('charCount');
if (textarea && charCount) {
    function updateCount() { charCount.textContent = textarea.value.length + ' / 1000'; }
    textarea.addEventListener('input', updateCount);
    updateCount();
}

document.getElementById('docForm').addEventListener('submit', function(e) {
    var btn = document.getElementById('submitDocBtn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting…'; }
});
</script>
@endsection
