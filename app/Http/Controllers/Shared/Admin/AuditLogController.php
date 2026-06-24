<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::orderByDesc('timestamp');

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        $logs = $query->paginate(25);

        $registryLogs = AuditLog::where('action', 'like', 'vendor_registry:%')
            ->orderByDesc('timestamp')
            ->limit(20)
            ->get()
            ->map(function ($log) {
                $obj             = new \stdClass();
                $obj->logged_at  = $log->timestamp;
                $obj->action     = ltrim(strstr($log->action, ':'), ':');
                $obj->email      = null;
                $obj->supplier_id = $log->supplier_id;
                $obj->result     = $log->affected_record;
                $obj->ip_address = null;
                $obj->vendor     = null;
                return $obj;
            });

        return view('shared.admin.audit-logs', compact('logs', 'registryLogs'));
    }
}
