<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Shared\SupplierNotification;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $service) {}

    public function index()
    {
        $userId = (int) session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $notifications = SupplierNotification::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate(20);

        $unreadCount = SupplierNotification::where('user_id', $userId)
            ->where('status', 'unread')
            ->count();

        return view('shared.notifications.index', compact('notifications', 'unreadCount'));
    }

    public function unreadCount()
    {
        $userId = (int) session('user_id');
        $count  = $userId
            ? SupplierNotification::where('user_id', $userId)->where('status', 'unread')->count()
            : 0;

        return response()->json(['count' => $count]);
    }

    public function markRead(int $id)
    {
        $userId = (int) session('user_id');
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification = SupplierNotification::where('notification_id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$notification) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $notification->update(['status' => 'read']);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllRead()
    {
        $userId = (int) session('user_id');
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $this->service->markAllAsRead($userId);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }
}
