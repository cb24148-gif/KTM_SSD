<?php

namespace App\Services\Module1;

use App\Models\Module1\Vendor;
use App\Models\Shared\AuditLog;
use Illuminate\Support\Facades\Log;

class VendorRegistryService
{
    public function resolveByEmail(string $email, ?int $userId = null, ?string $ipAddress = null): ?Vendor
    {
        $vendor = Vendor::where('email', $email)->first();

        $result = $vendor
            ? ($vendor->isActive() ? 'success' : $vendor->status)
            : 'not_found';

        $this->writeLog('vendor_registry:fetch', $email, $vendor?->supplier_id, $userId, $result, $ipAddress);

        return $vendor;
    }

    public function verifySubmissionEligibility(Vendor $vendor, ?int $userId = null, ?string $ipAddress = null): bool
    {
        $eligible = $vendor->isActive();
        $this->writeLog(
            'vendor_registry:submission_check',
            $vendor->email,
            $vendor->supplier_id,
            $userId,
            $eligible ? 'success' : 'inactive',
            $ipAddress
        );
        return $eligible;
    }

    public function logLoginCheck(string $email, ?Vendor $vendor, ?int $userId, ?string $ipAddress): void
    {
        $result = $vendor
            ? ($vendor->isActive() ? 'success' : $vendor->status)
            : 'not_found';

        $this->writeLog('vendor_registry:login_check', $email, $vendor?->supplier_id, $userId, $result, $ipAddress);
    }

    // Returns recent vendor_registry audit entries for a supplier.
    public function getRecentLogs(int $supplierId, int $limit = 10): \Illuminate\Support\Collection
    {
        return AuditLog::where('action', 'like', 'vendor_registry:%')
            ->where('supplier_id', $supplierId)
            ->orderByDesc('timestamp')
            ->limit($limit)
            ->get()
            ->map(function ($log) {
                $obj             = new \stdClass();
                $obj->logged_at  = $log->timestamp;
                $obj->action     = ltrim(strstr($log->action, ':'), ':');
                $obj->result     = $log->affected_record;
                $obj->ip_address = null;
                return $obj;
            });
    }

    private function writeLog(
        string $action,
        ?string $email,
        ?int $supplierId,
        ?int $userId,
        string $result,
        ?string $ipAddress
    ): void {
        try {
            AuditLog::create([
                'action'          => $action,
                'affected_record' => ($email ?? 'unknown') . ' — ' . $result . ($ipAddress ? ' [' . $ipAddress . ']' : ''),
                'timestamp'       => now(),
                'supplier_id'     => $supplierId,
                'user_id'         => $userId,
            ]);
        } catch (\Throwable $e) {
            Log::error('VendorRegistryService log write failed: ' . $e->getMessage());
        }
    }
}
