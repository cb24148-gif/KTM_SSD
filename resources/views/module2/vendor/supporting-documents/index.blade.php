@extends('layouts.app')
@section('title', 'My PO Submissions — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'po.index'])
    <div class="v-main" style="background:#f5f8fc;">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-folder2-open"></i> My PO Submissions</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>My PO Submissions</span>
                </div>
            </div>
            <div class="v-topbar-right">
                <a href="{{ route('vendor.po.create') }}" class="btn-upload-new">
                    <i class="bi bi-upload"></i> Submit PO
                </a>
            </div>
        </div>

        <div class="v-content">

            @if(session('success'))
                <div class="flash-ok"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-err"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif

            {{-- Stat cards --}}
            <div class="stat-row">
                <div class="stat-card">
                    <div class="sc-num">{{ $counts['all'] }}</div>
                    <div class="sc-label">Total</div>
                </div>
                <div class="stat-card">
                    <div class="sc-num" style="color:#003087;">{{ $counts['submitted'] }}</div>
                    <div class="sc-label">Submitted</div>
                </div>
                <div class="stat-card">
                    <div class="sc-num" style="color:#7c3aed;">{{ $counts['under_review'] }}</div>
                    <div class="sc-label">Under Review</div>
                </div>
                <div class="stat-card">
                    <div class="sc-num" style="color:#059669;">{{ $counts['approved'] }}</div>
                    <div class="sc-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="sc-num" style="color:#dc2626;">{{ $counts['rejected'] }}</div>
                    <div class="sc-label">Rejected</div>
                </div>
            </div>

            {{-- Approved refs notice --}}
            @if($counts['approved'] > 0)
            <div class="tip-box">
                <i class="bi bi-check-circle-fill" style="color:#059669;"></i>
                <span>You have <strong>{{ $counts['approved'] }} approved PO Number(s)</strong>. You can now <a href="{{ route('vendor.do.create') }}">Submit a Delivery Order</a>.</span>
            </div>
            @endif

            {{-- Document list --}}
            <div class="doc-list-card">
                <div class="dlc-header">
                    <i class="bi bi-files"></i> PO Submissions
                    <span class="dlc-count">{{ $docs->count() }}</span>
                </div>

                @if($docs->isEmpty())
                <div class="dlc-empty">
                    <i class="bi bi-inbox"></i>
                    <p>No PO submissions yet.</p>
                    <a href="{{ route('vendor.po.create') }}" class="btn-primary-sm">
                        <i class="bi bi-upload"></i> Submit Your First PO
                    </a>
                </div>
                @else
                <div class="dlc-body">
                    @foreach($docs as $doc)
                    @php
                        $badge = match($doc->status) {
                            'submitted'    => ['#003087','Submitted'],
                            'under_review' => ['#7c3aed','Under Review'],
                            'approved'     => ['#059669','Approved'],
                            'rejected'     => ['#dc2626','Rejected'],
                            default        => ['#6b7280',ucfirst($doc->status)],
                        };
                    @endphp
                    <div class="doc-row-item {{ $doc->status }}">
                        <div class="dri-left">
                            <div class="dri-icon">
                                <i class="bi bi-file-earmark-{{ str_ends_with($doc->file_path, '.pdf') ? 'pdf' : 'image' }}"></i>
                            </div>
                            <div class="dri-body">
                                <div class="dri-title">
                                    {{ $doc->title ?: 'Untitled Document' }}
                                    @if($doc->document_reference)
                                        <span class="ref-chip">{{ $doc->document_reference }}</span>
                                    @endif
                                </div>
                                <div class="dri-meta">
                                    Uploaded {{ $doc->created_at?->format('d M Y, H:i') }}
                                    @if($doc->reviewed_by && $doc->reviewed_at)
                                        · Reviewed by {{ $doc->reviewed_by }} on {{ $doc->reviewed_at->format('d M Y') }}
                                    @endif
                                </div>
                                @if($doc->status === 'rejected' && $doc->reason)
                                    <div class="dri-reason"><i class="bi bi-exclamation-circle"></i> {{ $doc->reason }}</div>
                                @endif
                                @if($doc->notes)
                                    <div class="dri-notes">{{ Str::limit($doc->notes, 100) }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="dri-right">
                            <span class="status-dot" style="background:{{ $badge[0] }};">{{ $badge[1] }}</span>
                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn-view-file">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

<style>
.v-topbar { height:auto;min-height:64px;padding:10px 28px;align-items:center; }
.v-topbar-left { display:flex;flex-direction:column;gap:3px; }
.v-topbar-right { display:flex;align-items:center; }
.btn-upload-new { display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:8px;background:#003087;color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:background .18s; }
.btn-upload-new:hover { background:#FFD100;color:#1A1A1A; }

.flash-ok  { padding:12px 16px;border-radius:10px;background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;margin-bottom:18px;font-size:13.5px;display:flex;align-items:center;gap:8px; }
.flash-err { padding:12px 16px;border-radius:10px;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;margin-bottom:18px;font-size:13.5px;display:flex;align-items:center;gap:8px; }

.stat-row { display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap; }
.stat-card { flex:1;min-width:100px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px 18px;text-align:center;box-shadow:0 1px 4px rgba(0,0,0,.04); }
.sc-num { font-size:1.8rem;font-weight:800;color:#1a1a2e;line-height:1; }
.sc-label { font-size:.75rem;color:#6b7280;font-weight:500;margin-top:.25rem;text-transform:uppercase;letter-spacing:.05em; }

.tip-box { display:flex;align-items:center;gap:10px;padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;margin-bottom:18px;font-size:13px;color:#166534; }
.tip-box a { color:#059669;font-weight:700;text-decoration:underline; }

.doc-list-card { background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.04); }
.dlc-header { display:flex;align-items:center;gap:8px;padding:13px 20px;border-bottom:1px solid #f3f4f6;background:#fafafa;font-size:13.5px;font-weight:700;color:#1A1A1A; }
.dlc-header>i { color:#003087; }
.dlc-count { margin-left:auto;background:#e5e7eb;color:#6b7280;font-size:11px;font-weight:700;padding:2px 8px;border-radius:10px; }
.dlc-empty { padding:48px 24px;text-align:center;color:#9ca3af; }
.dlc-empty>i { font-size:2.5rem;display:block;margin-bottom:.75rem;color:#d1d5db; }
.dlc-empty>p { margin:0 0 1rem;font-size:14px; }
.btn-primary-sm { display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;background:#003087;color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:background .18s; }
.btn-primary-sm:hover { background:#FFD100;color:#1A1A1A; }

.dlc-body { padding:8px 0; }
.doc-row-item { display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:14px 20px;border-bottom:1px solid #f9fafb;transition:background .15s; }
.doc-row-item:last-child { border-bottom:none; }
.doc-row-item:hover { background:#f9fafb; }
.dri-left { display:flex;align-items:flex-start;gap:12px;flex:1;min-width:0; }
.dri-icon { width:38px;height:38px;border-radius:9px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:18px;color:#003087;flex-shrink:0; }
.doc-row-item.approved .dri-icon { background:#f0fdf4;color:#059669; }
.doc-row-item.rejected .dri-icon { background:#fef2f2;color:#dc2626; }
.dri-body { flex:1;min-width:0; }
.dri-title { font-size:13.5px;font-weight:700;color:#1A1A1A;display:flex;align-items:center;gap:8px;flex-wrap:wrap; }
.ref-chip { background:#f0fdf4;color:#059669;border:1px solid #bbf7d0;font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:12px;font-family:'Courier New',monospace; }
.dri-meta { font-size:11.5px;color:#9ca3af;margin-top:3px; }
.dri-reason { font-size:12px;color:#dc2626;margin-top:5px;font-weight:600; }
.dri-reason i { margin-right:3px; }
.dri-notes { font-size:11.5px;color:#6b7280;margin-top:4px;font-style:italic; }
.dri-right { display:flex;flex-direction:column;align-items:flex-end;gap:8px;flex-shrink:0; }
.status-dot { display:inline-block;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700;color:#fff;text-align:center;white-space:nowrap; }
.btn-view-file { display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:7px;background:#eff6ff;color:#003087;font-size:12px;font-weight:700;text-decoration:none;border:1px solid #bfdbfe;transition:background .15s; }
.btn-view-file:hover { background:#003087;color:#fff;border-color:#003087; }
</style>
@endsection
