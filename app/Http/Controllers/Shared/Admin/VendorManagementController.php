<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;

class VendorManagementController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('supplier_name')->get();

        $customersByEmail = Customer::where('role', 'vendor')
            ->get()
            ->keyBy('email');

        $doCounts = DeliveryOrder::selectRaw('supplier_id, COUNT(*) as total')
            ->groupBy('supplier_id')
            ->pluck('total', 'supplier_id');

        $stats = [
            'total'    => $vendors->count(),
            'active'   => $vendors->filter(fn($v) => strtolower(trim($v->status ?? '')) === 'active')->count(),
            'inactive' => $vendors->filter(fn($v) => strtolower(trim($v->status ?? '')) !== 'active')->count(),
        ];

        return view('shared.admin.vendors.index', compact('vendors', 'customersByEmail', 'doCounts', 'stats'));
    }
}
