<?php

namespace App\Http\Controllers\Module2;

use App\Http\Controllers\Controller;
use App\Models\Module1\Vendor;
use App\Models\Module2\PurchaseOrder;

class PurchaseOrderController extends Controller
{
    private function getVendor(): ?Vendor
    {
        return Vendor::where('email', session('email'))->first();
    }

    public function index()
    {
        $vendor = $this->getVendor();

        $purchaseOrders = $vendor
            ? PurchaseOrder::forVendor($vendor->vendor_number)
                ->orderByDesc('issued_date')
                ->get()
            : collect();

        return view('module2.vendor.purchase-orders', compact('vendor', 'purchaseOrders'));
    }
}
