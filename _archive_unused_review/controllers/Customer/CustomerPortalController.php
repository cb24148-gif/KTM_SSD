<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;

class CustomerPortalController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────────────

    public function dashboard()
    {
        $totalDos      = DeliveryOrder::whereIn('status', ['submitted','under_review','approved'])->count();
        $approvedDos   = DeliveryOrder::where('status', 'approved')->count();
        $totalInvoices = Invoice::count();
        $paidInvoices  = Invoice::where('status', 'paid')->count();

        $recentDos = DeliveryOrder::with('supplier')
            ->whereNotIn('status', ['draft'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('customer.dashboard', compact(
            'totalDos', 'approvedDos',
            'totalInvoices', 'paidInvoices',
            'recentDos'
        ));
    }

    // ── Delivery Orders ───────────────────────────────────────────────

    public function deliveryOrders()
    {
        $dos = DeliveryOrder::with('supplier')
            ->whereNotIn('status', ['draft'])
            ->orderByDesc('created_at')
            ->get();

        $counts = [
            'all'          => $dos->count(),
            'submitted'    => $dos->where('status', 'submitted')->count(),
            'under_review' => $dos->where('status', 'under_review')->count(),
            'approved'     => $dos->where('status', 'approved')->count(),
            'rejected'     => $dos->where('status', 'rejected')->count(),
        ];

        return view('customer.delivery-orders', compact('dos', 'counts'));
    }

    public function doShow(int $id)
    {
        $do = DeliveryOrder::with('supplier')->findOrFail($id);
        return view('customer.do-show', compact('do'));
    }

    // ── Invoices ──────────────────────────────────────────────────────

    public function invoices()
    {
        $invoices = Invoice::with(['supplier', 'deliveryOrder'])
            ->orderByDesc('created_at')
            ->get();

        $counts = [
            'all'                => $invoices->count(),
            'finance_review'     => $invoices->where('status', 'finance_review')->count(),
            'payment_processing' => $invoices->where('status', 'payment_processing')->count(),
            'paid'               => $invoices->where('status', 'paid')->count(),
            'rejected'           => $invoices->where('status', 'rejected')->count(),
        ];

        return view('customer.invoices', compact('invoices', 'counts'));
    }

    // ── Payment Status ────────────────────────────────────────────────

    public function paymentStatus()
    {
        $invoices = Invoice::with(['supplier', 'deliveryOrder'])
            ->whereIn('status', ['payment_processing', 'paid'])
            ->orderByDesc('updated_at')
            ->get();

        $totalPaid       = $invoices->where('status', 'paid')->sum('total');
        $totalProcessing = $invoices->where('status', 'payment_processing')->sum('total');

        return view('customer.payment-status', compact('invoices', 'totalPaid', 'totalProcessing'));
    }
}
