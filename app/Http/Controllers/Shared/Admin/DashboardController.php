<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;
use App\Models\Shared\AuditLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userCounts = Customer::selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $stats = [
            'total_users'      => Customer::count(),
            'total_admins'     => $userCounts['admin']      ?? 0,
            'total_reviewers'  => $userCounts['reviewer']   ?? 0,
            'total_finance'    => $userCounts['finance']    ?? 0,
            'total_management' => $userCounts['management'] ?? 0,
            'total_vendors'    => Vendor::count(),
            'active_vendors'   => Vendor::active()->count(),
            'total_dos'        => DeliveryOrder::count(),
            'submitted_dos'    => DeliveryOrder::where('status', 'submitted')->count(),
            'approved_dos'     => DeliveryOrder::where('status', 'approved')->count(),
            'total_invoices'   => Invoice::count(),
            'paid_invoices'    => Invoice::where('status', 'paid')->count(),
        ];

        $recentDos  = DeliveryOrder::with('supplier')->orderByDesc('created_at')->limit(5)->get();
        $recentLogs = AuditLog::orderByDesc('timestamp')->limit(5)->get();

        return view('shared.admin.dashboard', compact('stats', 'recentDos', 'recentLogs'));
    }
}
