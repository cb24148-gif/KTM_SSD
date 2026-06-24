@php
    use App\Models\Shared\SupplierNotification;
    $notifUserId  = (int) session('user_id');
    $unreadCount  = 0;
    $recentNotifs = collect();
    if ($notifUserId) {
        $unreadCount  = SupplierNotification::where('user_id', $notifUserId)->where('status', 'unread')->count();
        $recentNotifs = SupplierNotification::where('user_id', $notifUserId)->orderByDesc('created_at')->limit(8)->get();
    }
@endphp

<div class="notif-bell-wrap" id="notifWrap">
    <button class="notif-bell-btn" id="notifBellBtn" type="button"
            aria-label="Notifications" title="Notifications"
            onclick="toggleNotifDropdown(event)">
        <i class="bi bi-bell-fill"></i>
        <span class="notif-badge" id="notifBadge" {{ $unreadCount === 0 ? 'style=display:none' : '' }}>
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    </button>

    <div class="notif-dropdown" id="notifDropdown" style="display:none;">
        <div class="notif-drop-header">
            <span class="notif-drop-title">
                <i class="bi bi-bell"></i> Notifications
                @if($unreadCount > 0)
                    <span class="notif-drop-badge" id="notifDropBadge">{{ $unreadCount }} unread</span>
                @endif
            </span>
            @if($recentNotifs->where('status','unread')->count() > 0)
            <form method="POST" action="{{ route('notifications.mark-all-read') }}" style="display:inline;" id="notifMarkAllForm">
                @csrf
                <button type="submit" class="notif-mark-all">Mark all read</button>
            </form>
            @endif
        </div>

        <div class="notif-list" id="notifList">
            @forelse($recentNotifs as $notif)
            <div class="notif-item {{ $notif->status === 'read' ? 'notif-read' : 'notif-unread' }}"
                 data-id="{{ $notif->notification_id }}"
                 onclick="readNotif({{ $notif->notification_id }})">
                <div class="notif-item-icon notif-icon-{{ $notif->type ?? 'info' }}">
                    @switch($notif->type)
                        @case('success') <i class="bi bi-check-circle-fill"></i> @break
                        @case('warning') <i class="bi bi-exclamation-triangle-fill"></i> @break
                        @case('error')   <i class="bi bi-x-circle-fill"></i> @break
                        @default         <i class="bi bi-info-circle-fill"></i>
                    @endswitch
                </div>
                <div class="notif-item-body">
                    <div class="notif-item-msg">{{ Str::limit($notif->content, 90) }}</div>
                    <div class="notif-item-time">{{ $notif->created_at?->diffForHumans() ?? '—' }}</div>
                </div>
                @if($notif->status !== 'read')
                <span class="notif-dot"></span>
                @endif
            </div>
            @empty
            <div class="notif-empty">
                <i class="bi bi-bell-slash"></i>
                <p>No notifications yet.</p>
            </div>
            @endforelse
        </div>

        <div class="notif-drop-footer">
            <a href="{{ route('notifications.index') }}" class="notif-view-all">
                View all notifications <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<style>
.notif-bell-wrap { position:relative; display:inline-flex; align-items:center; }
.notif-bell-btn {
    position:relative; background:none; border:none; cursor:pointer;
    width:36px; height:36px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    color:#6b7280; font-size:18px;
    transition:background .15s, color .15s;
}
.notif-bell-btn:hover { background:rgba(0,0,0,.07); color:#003087; }
.notif-badge {
    position:absolute; top:2px; right:2px;
    min-width:16px; height:16px; padding:0 3px;
    background:#dc2626; color:#fff; border:1.5px solid #fff;
    border-radius:99px; font-size:9px; font-weight:800;
    display:flex; align-items:center; justify-content:center;
    pointer-events:none;
}
.notif-dropdown {
    position:absolute; top:calc(100% + 8px); right:0;
    width:340px; background:#fff;
    border:1px solid #e5e7eb; border-radius:12px;
    box-shadow:0 8px 32px rgba(0,0,0,.14);
    z-index:9999; overflow:hidden;
}
.notif-drop-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:12px 16px; border-bottom:1px solid #e5e7eb; background:#fafafa;
}
.notif-drop-title { font-size:13px; font-weight:700; color:#1A1A1A; display:flex; align-items:center; gap:6px; }
.notif-drop-badge { font-size:10px; font-weight:700; background:#dc2626; color:#fff; border-radius:99px; padding:1px 7px; }
.notif-mark-all { background:none; border:none; cursor:pointer; font-size:11.5px; font-weight:600; color:#003087; text-decoration:underline; padding:0; }
.notif-mark-all:hover { color:#b45309; }
.notif-list { max-height:340px; overflow-y:auto; }
.notif-item {
    display:flex; align-items:flex-start; gap:10px;
    padding:11px 14px; border-bottom:1px solid #e9eaeb;
    cursor:pointer; position:relative;
    transition:background .15s;
}
.notif-item:last-child { border-bottom:none; }
.notif-read  { background:#F1F3F5; }
.notif-read:hover { background:#E4E6E9; }
.notif-unread { background:#FFF8D9; border-left:3px solid #FFD100; }
.notif-unread:hover { background:#FFF3B0; }
.notif-item-icon { width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; margin-top:1px; }
.notif-icon-info    { background:#eff6ff; color:#003087; }
.notif-icon-success { background:#dcfce7; color:#166534; }
.notif-icon-warning { background:#fffbeb; color:#b45309; }
.notif-icon-error   { background:#fef2f2; color:#dc2626; }
.notif-item-body { flex:1; min-width:0; }
.notif-item-msg { font-size:12px; color:#4b5563; line-height:1.4; }
.notif-read .notif-item-msg { color:#6b7280; }
.notif-item-time { font-size:11px; color:#9ca3af; margin-top:3px; }
.notif-dot { position:absolute; top:14px; right:12px; width:7px; height:7px; background:#e07b00; border-radius:50%; flex-shrink:0; }
.notif-empty { text-align:center; padding:32px 16px; color:#9ca3af; }
.notif-empty i { font-size:28px; display:block; margin-bottom:8px; }
.notif-empty p { font-size:13px; margin:0; }
.notif-drop-footer { padding:10px 16px; border-top:1px solid #e5e7eb; background:#fafafa; text-align:center; }
.notif-view-all { font-size:12.5px; font-weight:700; color:#003087; text-decoration:none; display:inline-flex; align-items:center; gap:4px; }
.notif-view-all:hover { color:#FFD100; }
@media print { .notif-bell-wrap { display:none !important; } }
</style>

<script>
(function () {
    var _open = false;
    var _csrf = '{{ csrf_token() }}';

    window.toggleNotifDropdown = function (e) {
        e.stopPropagation();
        var drop = document.getElementById('notifDropdown');
        _open = !_open;
        drop.style.display = _open ? 'block' : 'none';
    };

    document.addEventListener('click', function (e) {
        var wrap = document.getElementById('notifWrap');
        if (wrap && !wrap.contains(e.target)) {
            var drop = document.getElementById('notifDropdown');
            if (drop) { drop.style.display = 'none'; _open = false; }
        }
    });

    window.readNotif = function (id) {
        fetch('/notifications/' + id + '/read', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': _csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        })
        .then(function (r) { return r.json(); })
        .then(function () {
            var item = document.querySelector('.notif-item[data-id="' + id + '"]');
            if (item) {
                item.classList.remove('notif-unread');
                item.classList.add('notif-read');
                var dot = item.querySelector('.notif-dot');
                if (dot) dot.remove();
            }
            _refreshBadge();
        })
        .catch(function () {});
    };

    var markAllForm = document.getElementById('notifMarkAllForm');
    if (markAllForm) {
        markAllForm.addEventListener('submit', function (e) {
            e.preventDefault();
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': _csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            })
            .then(function (r) { return r.json(); })
            .then(function () {
                document.querySelectorAll('.notif-item.notif-unread').forEach(function (item) {
                    item.classList.remove('notif-unread');
                    item.classList.add('notif-read');
                    var dot = item.querySelector('.notif-dot');
                    if (dot) dot.remove();
                });
                var badge = document.getElementById('notifBadge');
                if (badge) badge.style.display = 'none';
                var dropBadge = document.getElementById('notifDropBadge');
                if (dropBadge) dropBadge.remove();
                markAllForm.style.display = 'none';
            })
            .catch(function () {});
        });
    }

    function _refreshBadge() {
        fetch('/notifications/unread-count', { headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            var badge = document.getElementById('notifBadge');
            var dropBadge = document.getElementById('notifDropBadge');
            if (!badge) return;
            if (d.count > 0) {
                badge.textContent = d.count > 99 ? '99+' : d.count;
                badge.style.display = '';
                if (dropBadge) dropBadge.textContent = d.count + ' unread';
            } else {
                badge.style.display = 'none';
                if (dropBadge) dropBadge.remove();
                var form = document.getElementById('notifMarkAllForm');
                if (form) form.style.display = 'none';
            }
        });
    }
})();
</script>
