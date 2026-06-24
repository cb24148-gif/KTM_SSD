<?php

namespace App\Services;

use App\Models\Module1\Customer;
use App\Models\Shared\SupplierNotification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function notifyUser(
        int $recipientId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $actionUrl = null,
        ?string $reference = null,
        ?int $supplierId = null
    ): void {
        try {
            $content = $title ? "{$title}: {$message}" : $message;
            SupplierNotification::create([
                'user_id'     => $recipientId,
                'supplier_id' => $supplierId,
                'type'        => $type,
                'status'      => 'unread',
                'content'     => $content,
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('NotificationService::notifyUser failed: ' . $e->getMessage());
        }
    }

    public function notifyRole(
        string $role,
        string $title,
        string $message,
        string $type = 'info',
        ?string $actionUrl = null,
        ?string $reference = null,
        ?int $supplierId = null
    ): void {
        try {
            $users = Customer::where('role', $role)->where('status', 'active')->get();
            foreach ($users as $user) {
                $this->notifyUser($user->user_id, $title, $message, $type, $actionUrl, $reference, $supplierId);
            }
        } catch (\Throwable $e) {
            Log::error('NotificationService::notifyRole failed: ' . $e->getMessage());
        }
    }

    public function markAllAsRead(int $userId): int
    {
        try {
            return SupplierNotification::where('user_id', $userId)
                ->where('status', 'unread')
                ->update(['status' => 'read']);
        } catch (\Throwable $e) {
            Log::error('NotificationService::markAllAsRead failed: ' . $e->getMessage());
            return 0;
        }
    }
}
