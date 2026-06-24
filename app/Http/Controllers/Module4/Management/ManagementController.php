<?php

namespace App\Http\Controllers\Module4\Management;

use App\Http\Controllers\Controller;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;
use Carbon\Carbon;

class ManagementController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_vendors'     => Vendor::count(),
            'active_vendors'    => Vendor::active()->count(),
            'total_dos'         => DeliveryOrder::count(),
            'submitted_dos'     => DeliveryOrder::where('status', 'submitted')->count(),
            'approved_dos'      => DeliveryOrder::where('status', 'approved')->count(),
            'rejected_dos'      => DeliveryOrder::where('status', 'rejected')->count(),
            'total_invoices'    => Invoice::count(),
            'paid_invoices'     => Invoice::where('status', 'paid')->count(),
            'approved_invoices' => Invoice::where('status', 'approved')->count(),
        ];

        $recentDos = DeliveryOrder::orderByDesc('created_at')->limit(10)->get();

        return view('module4.management.dashboard', compact('stats', 'recentDos'));
    }

    public function invoiceAging()
    {
        $invoices = Invoice::with(['supplier', 'deliveryOrder'])
            ->orderByDesc('created_at')
            ->get();

        $today = Carbon::today();

        $rows = $invoices->map(function ($inv) use ($today) {
            $dueDate     = Carbon::parse($inv->issue_date)->addDays(30);
            $agingDays   = $inv->status === 'paid' ? 0 : max(0, $today->diffInDays($dueDate, false) * -1);
            $outstanding = in_array($inv->status, ['paid', 'rejected']) ? 0 : (float) ($inv->total ?? 0);

            $bucket = match (true) {
                $agingDays <= 0    => 'current',
                $agingDays <= 30   => '1_30',
                $agingDays <= 60   => '31_60',
                $agingDays <= 90   => '61_90',
                default            => 'over_90',
            };

            return [
                'invoice'     => $inv,
                'due_date'    => $dueDate,
                'aging_days'  => $agingDays,
                'outstanding' => $outstanding,
                'bucket'      => $bucket,
            ];
        });

        $buckets = [
            'current' => $rows->where('bucket', 'current'),
            '1_30'    => $rows->where('bucket', '1_30'),
            '31_60'   => $rows->where('bucket', '31_60'),
            '61_90'   => $rows->where('bucket', '61_90'),
            'over_90' => $rows->where('bucket', 'over_90'),
        ];

        $totals = [
            'outstanding' => $rows->sum('outstanding'),
            'current'     => $rows->where('bucket', 'current')->sum('outstanding'),
            '1_30'        => $rows->where('bucket', '1_30')->sum('outstanding'),
            '31_60'       => $rows->where('bucket', '31_60')->sum('outstanding'),
            '61_90'       => $rows->where('bucket', '61_90')->sum('outstanding'),
            'over_90'     => $rows->where('bucket', 'over_90')->sum('outstanding'),
        ];

        return view('module4.management.invoice-aging', compact('rows', 'buckets', 'totals'));
    }

    public function invoiceSummary()
    {
        $invoices = Invoice::with('supplier')->orderByDesc('created_at')->get();

        $counts = [
            'submitted'          => $invoices->where('status', 'submitted')->count(),
            'finance_review'     => $invoices->where('status', 'finance_review')->count(),
            'payment_processing' => $invoices->where('status', 'payment_processing')->count(),
            'paid'               => $invoices->where('status', 'paid')->count(),
            'rejected'           => $invoices->where('status', 'rejected')->count(),
            'overdue'            => $invoices->where('status', 'overdue')->count(),
            'total'              => $invoices->count(),
        ];

        $amounts = [
            'total_invoiced' => $invoices->sum('total'),
            'total_paid'     => $invoices->where('status', 'paid')->sum('total'),
            'total_pending'  => $invoices->whereIn('status', ['submitted', 'finance_review', 'payment_processing'])->sum('total'),
            'total_rejected' => $invoices->where('status', 'rejected')->sum('total'),
        ];

        return view('module4.management.invoice-summary', compact('invoices', 'counts', 'amounts'));
    }
}
