<?php

namespace App\Http\Controllers\Module1;

use App\Http\Controllers\Controller;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;
use App\Services\Module1\VendorRegistryService;

class VendorController extends Controller
{
    public function __construct(private VendorRegistryService $registry) {}

    public function dashboard()
    {
        $vendor = $this->registry->resolveByEmail(
            session('email'),
            session('user_id'),
            request()->ip()
        );

        return view('module1.vendor.dashboard', compact('vendor'));
    }

    public function profile()
    {
        $vendor = $this->registry->resolveByEmail(
            session('email'),
            session('user_id'),
            request()->ip()
        );

        $recentLogs = $vendor
            ? $this->registry->getRecentLogs($vendor->supplier_id, 5)
            : collect();

        return view('module1.vendor.profile', compact('vendor', 'recentLogs'));
    }

    public function status()
    {
        $vendor = $this->registry->resolveByEmail(
            session('email'),
            session('user_id'),
            request()->ip()
        );

        $recentLogs = $vendor
            ? $this->registry->getRecentLogs($vendor->supplier_id, 10)
            : collect();

        // ── Module 2: Delivery Order counts by status ─────────────────
        $doStats  = [];
        $doTotal  = 0;
        if ($vendor) {
            $doStats = DeliveryOrder::where('supplier_id', $vendor->supplier_id)
                ->selectRaw('status, count(*) as cnt')
                ->groupBy('status')
                ->pluck('cnt', 'status')
                ->toArray();
            $doTotal = array_sum($doStats);
        }

        // ── Module 3: Invoice counts by status ────────────────────────
        $invoiceStats  = [];
        $invoiceTotal  = 0;
        if ($vendor) {
            $invoiceStats = Invoice::where('supplier_id', $vendor->supplier_id)
                ->selectRaw('status, count(*) as cnt')
                ->groupBy('status')
                ->pluck('cnt', 'status')
                ->toArray();
            $invoiceTotal = array_sum($invoiceStats);
        }

        return view('module1.vendor.status', compact(
            'vendor', 'recentLogs', 'doStats', 'doTotal', 'invoiceStats', 'invoiceTotal'
        ));
    }

    public function restricted()
    {
        $vendor = Vendor::where('email', session('email'))->first();
        return view('module1.vendor.restricted', compact('vendor'));
    }
}
