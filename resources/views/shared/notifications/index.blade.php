<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications — KTM eDOIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f0f4f8; min-height:100vh; font-family:'Segoe UI',sans-serif; }
        .notif-header {
            background:#fff; border-bottom:1px solid #e5e7eb;
            padding:0 28px; height:58px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:50;
            box-shadow:0 1px 6px rgba(0,0,0,.06);
        }
        .notif-header-left { display:flex; align-items:center; gap:14px; }
        .notif-back-btn {
            display:flex; align-items:center; justify-content:center;
            width:34px; height:34px; border-radius:8px;
            background:#f3f4f6; color:#374151; text-decoration:none;
            transition:background .15s;
        }
        .notif-back-btn:hover { background:#e5e7eb; color:#1A1A1A; }
        .notif-header-title { font-size:16px; font-weight:700; color:#1A1A1A; display:flex; align-items:center; gap:8px; }
        .notif-unread-pill { font-size:12px; font-weight:700; background:#dc2626; color:#fff; border-radius:99px; padding:2px 10px; }
        .mark-all-btn {
            font-size:12.5px; font-weight:700; color:#003087;
            background:none; border:1.5px solid #003087;
            padding:5px 14px; border-radius:7px; cursor:pointer;
            transition:background .15s, color .15s;
        }
        .mark-all-btn:hover { background:#003087; color:#fff; }
        .notif-page-wrap { max-width:760px; margin:28px auto; padding:0 16px; }
        .notif-page-list { display:flex; flex-direction:column; gap:0; }
        .notif-page-item {
            display:flex; align-items:flex-start; gap:14px;
            padding:16px 20px;
            border:1px solid #e5e7eb; border-bottom:none;
            transition:background .15s;
        }
        .notif-page-item:first-child { border-radius:10px 10px 0 0; }
        .notif-page-item:last-child  { border-radius:0 0 10px 10px; border-bottom:1px solid #e5e7eb; }
        .notif-page-item:only-child  { border-radius:10px; border-bottom:1px solid #e5e7eb; }
        .notif-page-read   { background:#F1F3F5; }
        .notif-page-read:hover { background:#E4E6E9; }
        .notif-page-unread { background:#FFF8D9; border-left:4px solid #FFD100; }
        .notif-page-unread:hover { background:#FFF3B0; }
        .notif-page-icon { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; margin-top:2px; }
        .notif-icon-info    { background:#eff6ff; color:#003087; }
        .notif-icon-success { background:#dcfce7; color:#166534; }
        .notif-icon-warning { background:#fffbeb; color:#b45309; }
        .notif-icon-error   { background:#fef2f2; color:#dc2626; }
        .notif-page-body { flex:1; min-width:0; }
        .notif-page-msg  { font-size:13.5px; color:#374151; line-height:1.5; }
        .notif-page-time { font-size:11.5px; color:#9ca3af; margin-top:5px; display:flex; align-items:center; gap:4px; }
        .notif-page-actions { flex-shrink:0; display:flex; align-items:center; }
        .notif-read-btn  { padding:6px 14px; border-radius:7px; font-size:12.5px; font-weight:700; background:#f3f4f6; color:#374151; border:1px solid #e5e7eb; cursor:pointer; transition:background .15s; }
        .notif-read-btn:hover { background:#e5e7eb; }
        .notif-read-label { font-size:12px; color:#9ca3af; display:flex; align-items:center; gap:4px; }
        .notif-page-empty { text-align:center; padding:60px 20px; background:#fff; border-radius:10px; border:1px solid #e5e7eb; color:#9ca3af; }
        .notif-page-empty i { font-size:48px; display:block; margin-bottom:12px; }
        .notif-page-empty p { font-size:15px; margin:0; font-weight:600; }
        @media print { * { display:none !important; } }
    </style>
</head>
<body>
@php
    $role = session('role', 'vendor');
    $dashRoute = match($role) {
        'admin'      => 'admin.dashboard',
        'reviewer'   => 'reviewer.dashboard',
        'finance'    => 'finance.dashboard',
        'management' => 'management.dashboard',
        default      => 'vendor.dashboard',
    };
@endphp

<div class="notif-header">
    <div class="notif-header-left">
        <a href="{{ route($dashRoute) }}" class="notif-back-btn" title="Back to Dashboard">
            <i class="bi bi-arrow-left" style="font-size:16px;"></i>
        </a>
        <span class="notif-header-title">
            <i class="bi bi-bell" style="color:#003087;"></i>
            Notifications
            @if($unreadCount > 0)
                <span class="notif-unread-pill">{{ $unreadCount }} unread</span>
            @endif
        </span>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="mark-all-btn">
                <i class="bi bi-check-all"></i> Mark All Read
            </button>
        </form>
        @endif
    </div>
</div>

<div class="notif-page-wrap">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="notif-page-list">
        @forelse($notifications as $notif)
        <div class="notif-page-item {{ $notif->status === 'read' ? 'notif-page-read' : 'notif-page-unread' }}"
             data-id="{{ $notif->notification_id }}">
            <div class="notif-page-icon notif-icon-{{ $notif->type ?? 'info' }}">
                @switch($notif->type)
                    @case('success') <i class="bi bi-check-circle-fill"></i> @break
                    @case('warning') <i class="bi bi-exclamation-triangle-fill"></i> @break
                    @case('error')   <i class="bi bi-x-circle-fill"></i> @break
                    @default         <i class="bi bi-info-circle-fill"></i>
                @endswitch
            </div>
            <div class="notif-page-body">
                <div class="notif-page-msg">{{ $notif->content }}</div>
                <div class="notif-page-time">
                    <i class="bi bi-clock"></i>
                    {{ $notif->created_at?->format('d M Y, H:i') }}
                    &nbsp;·&nbsp;
                    {{ $notif->created_at?->diffForHumans() }}
                </div>
            </div>
            <div class="notif-page-actions">
                @if($notif->status !== 'read')
                <form method="POST" action="{{ route('notifications.read', $notif->notification_id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="notif-read-btn">Mark Read</button>
                </form>
                @else
                <span class="notif-read-label"><i class="bi bi-check2-all"></i> Read</span>
                @endif
            </div>
        </div>
        @empty
        <div class="notif-page-empty">
            <i class="bi bi-bell-slash"></i>
            <p>No notifications yet.</p>
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
