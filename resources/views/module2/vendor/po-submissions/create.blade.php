@extends('layouts.app')
@section('title', 'Submit New PO — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'po.index'])
    <div class="v-main" style="background:#f5f8fc;">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-file-earmark-plus"></i> Submit New PO</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.po.index') }}">PO List</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Submit New PO</span>
                </div>
            </div>
        </div>

        <div class="v-content">
        <div style="max-width:680px;margin:0 auto;">

            {{-- Vendor bar --}}
            @if($vendor)
            <div class="vendor-bar">
                <i class="bi bi-building"></i>
                <span class="vb-name">{{ $vendor->supplier_name }}</span>
                <span class="vb-dot">·</span>
                <span class="vb-num">{{ $vendor->vendor_number }}</span>
                <span class="vb-pill {{ $vendor->isActive() ? 'vb-active' : 'vb-inactive' }}">{{ ucfirst($vendor->status) }}</span>
            </div>
            @endif

            {{-- Validation errors --}}
            @if($errors->any())
            <div class="alert-box alert-err">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Please fix the following:</strong>
                    @foreach($errors->all() as $err)
                        <div style="margin-top:3px;">{{ $err }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Info banner --}}
            <div class="alert-box alert-info">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>How this works</strong>
                    <p>Upload your Purchase Order document. KTMB will review it and generate an official PO Number upon approval. You can then use that PO Number to create a Delivery Order.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('vendor.po.store') }}" enctype="multipart/form-data" id="poForm">
                @csrf

                <div class="form-card">
                    <div class="card-head">
                        <div class="card-icon"><i class="bi bi-file-earmark-text"></i></div>
                        <span>Purchase Order Document</span>
                    </div>
                    <div class="card-body">

                        {{-- Purchase Order Document Upload --}}
                        <div class="field-group">
                            <label class="field-label">
                                Purchase Order Document <span class="req">*</span>
                            </label>
                            <div class="upload-zone {{ $errors->has('po_document') ? 'upload-zone-err' : '' }}"
                                 id="uploadZone"
                                 onclick="document.getElementById('poFile').click()">
                                <input type="file" name="po_document" id="poFile"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       style="display:none;"
                                       onchange="onFileChange(this)">
                                <div id="uploadUI">
                                    <i class="bi bi-cloud-arrow-up" style="font-size:32px;color:#9ca3af;display:block;margin-bottom:8px;"></i>
                                    <div style="font-size:13.5px;font-weight:600;color:#374151;">Click to select your Purchase Order document</div>
                                    <div style="font-size:11.5px;color:#9ca3af;margin-top:4px;">Accepted: PDF, JPG, JPEG, PNG — max 10 MB</div>
                                </div>
                                <div id="uploadSelected" style="display:none;">
                                    <i class="bi bi-file-earmark-check" style="font-size:28px;color:#059669;display:block;margin-bottom:6px;"></i>
                                    <div id="uploadFileName" style="font-size:13px;font-weight:700;color:#166534;word-break:break-all;"></div>
                                    <button type="button" onclick="event.stopPropagation();clearFile()" class="clear-btn">
                                        <i class="bi bi-x-circle-fill"></i> Remove
                                    </button>
                                </div>
                            </div>
                            @error('po_document')
                                <div class="field-error-msg">{{ $message }}</div>
                            @enderror
                            <div class="field-hint">This is your Purchase Order document, not a proof of delivery. Max 10 MB.</div>
                        </div>

                        {{-- Notes --}}
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">
                                Notes <span class="field-opt">(optional)</span>
                            </label>
                            <textarea name="notes" id="notesField"
                                      class="field-input field-textarea {{ $errors->has('notes') ? 'field-err' : '' }}"
                                      placeholder="Any additional information for the KTMB reviewer…"
                                      maxlength="1000">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="field-error-msg">{{ $message }}</div>
                            @enderror
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px;">
                                <span class="field-hint" style="margin-top:0;">Optional. Max 1,000 characters.</span>
                                <span class="char-count" id="charCount">0 / 1000</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Action bar --}}
                <div class="action-bar">
                    <a href="{{ route('vendor.po.index') }}" class="btn-cancel">
                        <i class="bi bi-arrow-left"></i> Back to PO List
                    </a>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="bi bi-send-fill"></i> Submit New PO
                    </button>
                </div>
            </form>

            {{-- Workflow diagram --}}
            <div class="workflow-card">
                <div class="wf-head"><i class="bi bi-diagram-3"></i> PO Submission Workflow</div>
                <div class="wf-track">
                    <div class="wf-step wf-current">
                        <div class="wf-dot"><i class="bi bi-upload"></i></div>
                        <div class="wf-label">Submit PO</div>
                        <div class="wf-desc">Upload PO document</div>
                    </div>
                    <div class="wf-line"></div>
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-search"></i></div>
                        <div class="wf-label">Under Review</div>
                        <div class="wf-desc">KTMB reviews PO</div>
                    </div>
                    <div class="wf-line"></div>
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-check-circle"></i></div>
                        <div class="wf-label">Approved</div>
                        <div class="wf-desc">PO Number generated by KTMB</div>
                    </div>
                    <div class="wf-line"></div>
                    <div class="wf-step">
                        <div class="wf-dot"><i class="bi bi-truck"></i></div>
                        <div class="wf-label">Create DO</div>
                        <div class="wf-desc">Use PO Number in DO List</div>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </div>
</div>

<style>
.v-topbar { height:auto;min-height:64px;padding:10px 28px;display:flex;align-items:center; }
.v-topbar-left { display:flex;flex-direction:column;gap:3px; }

.vendor-bar {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 18px; margin-bottom: 18px;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
    font-size: 13px; color: #374151; box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.vendor-bar > i { color: #003087; font-size: 15px; flex-shrink: 0; }
.vb-name { font-weight: 700; color: #1A1A1A; }
.vb-dot  { color: #d1d5db; }
.vb-num  { font-family: 'Courier New', monospace; font-size: 12px; color: #6b7280; }
.vb-pill { margin-left: auto; padding: 3px 12px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
.vb-active   { background: #dcfce7; color: #166534; }
.vb-inactive { background: #fee2e2; color: #991b1b; }

.alert-box {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px 18px; border-radius: 10px; margin-bottom: 18px; font-size: 13px;
}
.alert-box > i { font-size: 17px; flex-shrink: 0; margin-top: 1px; }
.alert-box strong { display: block; margin-bottom: 4px; font-weight: 700; }
.alert-box p { margin: 0; opacity: .85; line-height: 1.5; }
.alert-err  { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
.alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }

.form-card {
    background: #fff; border-radius: 12px; border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,.04); overflow: hidden; margin-bottom: 18px;
}
.card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 13px 20px; border-bottom: 1px solid #f3f4f6;
    background: #fafafa; font-size: 13.5px; font-weight: 700; color: #1A1A1A;
}
.card-icon {
    width: 28px; height: 28px; border-radius: 7px;
    background: #003087; display: flex; align-items: center; justify-content: center;
    font-size: 15px; color: #FFD100; flex-shrink: 0;
}
.card-body { padding: 22px; }

.field-group { margin-bottom: 20px; }
.field-label { display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 7px; }
.req { color: #dc2626; }
.field-opt { font-size: 11px; color: #9ca3af; font-weight: 500; margin-left: 4px; }
.field-input {
    width: 100%; padding: 10px 12px; border: 1.5px solid #d1d5db; border-radius: 8px;
    font-size: 13.5px; color: #1A1A1A; background: #fff; outline: none;
    box-sizing: border-box; font-family: inherit; transition: border-color .18s;
}
.field-input:focus { border-color: #003087; }
.field-err { border-color: #dc2626 !important; }
.field-textarea { height: 110px; resize: vertical; line-height: 1.55; }
.field-hint { font-size: 11.5px; color: #9ca3af; margin-top: 5px; display: block; }
.field-error-msg { font-size: 12px; color: #dc2626; margin-top: 4px; font-weight: 600; }
.char-count { font-size: 11.5px; color: #9ca3af; }

.upload-zone {
    min-height: 160px; border: 2px dashed #d1d5db; border-radius: 10px;
    cursor: pointer; background: #fafafa; box-sizing: border-box;
    transition: border-color .18s, background .18s;
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; text-align: center; padding: 24px 20px;
}
.upload-zone:hover { border-color: #003087; background: #f0f4ff; }
.upload-zone-err { border-color: #dc2626 !important; }
.clear-btn {
    display: inline-flex; align-items: center; gap: 5px;
    margin-top: 10px; padding: 5px 14px; border-radius: 6px;
    background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;
    cursor: pointer; font-size: 12.5px; font-weight: 700;
}
.clear-btn:hover { background: #dc2626; color: #fff; }

.action-bar {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 16px 22px; background: #fff; border-radius: 12px;
    border: 1px solid #e5e7eb; box-shadow: 0 2px 8px rgba(0,0,0,.04); margin-bottom: 20px;
}
.btn-cancel {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 700;
    background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; text-decoration: none;
    transition: background .18s;
}
.btn-cancel:hover { background: #e5e7eb; }
.btn-submit {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 24px; border-radius: 8px; font-size: 13.5px; font-weight: 700;
    background: #003087; color: #FFD100; border: none; cursor: pointer;
    font-family: inherit; transition: background .18s;
}
.btn-submit:hover:not(:disabled) { background: #002060; }
.btn-submit:disabled { opacity: .45; cursor: not-allowed; }

.workflow-card {
    background: #fff; border: 1px solid #e5e7eb; border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04); overflow: hidden;
}
.wf-head {
    display: flex; align-items: center; gap: 8px;
    padding: 13px 20px; border-bottom: 1px solid #f3f4f6;
    background: #fafafa; font-size: 13.5px; font-weight: 700; color: #1A1A1A;
}
.wf-head > i { color: #003087; font-size: 16px; }
.wf-track { display: flex; align-items: flex-start; padding: 24px 28px 22px; }
.wf-step {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; text-align: center; min-width: 0;
}
.wf-dot {
    width: 40px; height: 40px; border-radius: 50%;
    border: 2px dashed #e5e7eb; background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; color: #9ca3af; margin-bottom: 8px; flex-shrink: 0;
}
.wf-current .wf-dot { background: #003087; color: #FFD100; border: none; box-shadow: 0 0 0 4px rgba(0,48,135,.15); }
.wf-current .wf-label { color: #003087; font-weight: 800; }
.wf-label { font-size: 12px; font-weight: 700; color: #9ca3af; }
.wf-desc  { font-size: 10.5px; color: #b5bec9; margin-top: 2px; max-width: 80px; }
.wf-line  { flex-shrink: 0; width: 30px; height: 2px; background: #e5e7eb; align-self: flex-start; margin-top: 19px; }
</style>

<script>
function onFileChange(input) {
    const zone  = document.getElementById('uploadZone');
    const ui    = document.getElementById('uploadUI');
    const sel   = document.getElementById('uploadSelected');
    const fname = document.getElementById('uploadFileName');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        ui.style.display  = 'none';
        sel.style.display = 'block';
        fname.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        zone.style.borderColor = '#059669';
        zone.style.background  = '#f0fdf4';
    }
}

function clearFile() {
    document.getElementById('poFile').value = '';
    document.getElementById('uploadUI').style.display  = 'block';
    document.getElementById('uploadSelected').style.display = 'none';
    const zone = document.getElementById('uploadZone');
    zone.style.borderColor = '';
    zone.style.background  = '';
}

var ta = document.getElementById('notesField');
var cc = document.getElementById('charCount');
if (ta && cc) {
    function upd() { cc.textContent = ta.value.length + ' / 1000'; }
    ta.addEventListener('input', upd);
    upd();
}

document.getElementById('poForm').addEventListener('submit', function() {
    var btn = document.getElementById('submitBtn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting…'; }
});
</script>
@endsection
