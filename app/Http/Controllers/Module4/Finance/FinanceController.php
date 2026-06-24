<?php

namespace App\Http\Controllers\Module4\Finance;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FinanceController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────────────

    public function dashboard()
    {
        $all = Invoice::with('supplier')->orderByDesc('updated_at')->get();

        $counts = [
            'all'                => $all->count(),
            'pending'            => $all->where('status', 'submitted')->count(),
            'finance_review'     => $all->where('status', 'finance_review')->count(),
            'payment_processing' => $all->where('status', 'payment_processing')->count(),
            'paid'               => $all->where('status', 'paid')->count(),
            'rejected'           => $all->where('status', 'rejected')->count(),
        ];

        $recent = $all->take(8);

        return view('module4.finance.dashboard', compact('counts', 'recent'));
    }

    // ── Invoice list ──────────────────────────────────────────────────

    public function invoices()
    {
        $invoices = Invoice::with(['supplier', 'deliveryOrder'])
            ->orderByDesc('created_at')
            ->get();

        $counts = [
            'all'                => $invoices->count(),
            'pending'            => $invoices->where('status', 'submitted')->count(),
            'finance_review'     => $invoices->where('status', 'finance_review')->count(),
            'payment_processing' => $invoices->where('status', 'payment_processing')->count(),
            'paid'               => $invoices->where('status', 'paid')->count(),
            'rejected'           => $invoices->where('status', 'rejected')->count(),
        ];

        return view('module4.finance.invoices', compact('invoices', 'counts'));
    }

    // ── Invoice detail ────────────────────────────────────────────────

    public function show(int $id)
    {
        $invoice = Invoice::with(['deliveryOrder', 'supplier'])->findOrFail($id);
        $do      = $invoice->deliveryOrder;
        $vendor  = $invoice->supplier;

        $dueDate  = \Carbon\Carbon::parse($invoice->issue_date)->addDays(30);
        $proofUrl = ($do && $do->proof_link) ? route('do.proof', $do->do_id) : null;
        $logoSrc  = asset('images/ktmb-logo-transparent.png');

        return view('module4.finance.invoice-show', compact(
            'invoice', 'do', 'vendor', 'dueDate', 'proofUrl', 'logoSrc'
        ));
    }

    // ── Review / status change ────────────────────────────────────────

    public function review(Request $request, int $id)
    {
        $invoice = Invoice::with('deliveryOrder')->findOrFail($id);

        $validated = $request->validate([
            'status'   => 'required|in:finance_review,payment_processing,paid,rejected',
            'discount' => 'nullable|numeric|min:0',
            'reason'   => 'nullable|string|max:1000',
        ], ['status.required' => 'Please select a status.']);

        if ($validated['status'] === 'rejected' && empty(trim($validated['reason'] ?? ''))) {
            return back()->withErrors(['reason' => 'A rejection reason is required.'])->withInput();
        }

        $oldStatus = $invoice->status;

        // Finance may override discount (e.g., to apply penalty deduction)
        $discount = $validated['discount'] !== null
            ? (float) $validated['discount']
            : (float) ($invoice->discount ?? 0);

        $newTotal = round(
            (float) $invoice->subtotal + (float) $invoice->tax - $discount,
            2
        );

        $invoice->status   = $validated['status'];
        $invoice->discount = $discount;
        $invoice->total    = max(0, $newTotal);
        $invoice->reason   = $validated['status'] === 'rejected' ? trim($validated['reason']) : ($validated['reason'] ?? null);
        $invoice->staff_id = session('username');
        $invoice->save();

        // Resolve the vendor user to notify
        $notifUserId = null;
        if ($vendor = $invoice->supplier) {
            $notifCustomer = Customer::where('email', $vendor->email)->first();
            $notifUserId   = $notifCustomer?->user_id;
        }
        if (!$notifUserId) {
            // Fallback: look up via DO
            $notifUserId = $invoice->deliveryOrder?->user_id;
        }

        $statusMessages = [
            'finance_review'     => "Invoice {$invoice->invoice_number} is now under Finance review.",
            'payment_processing' => "Invoice {$invoice->invoice_number} has been approved and is being processed for payment.",
            'paid'               => "Invoice {$invoice->invoice_number} has been paid — RM " . number_format($newTotal, 2) . '.',
            'rejected'           => "Invoice {$invoice->invoice_number} was rejected by Finance. Reason: " . ($invoice->reason ?? 'No reason provided.'),
        ];

        $notifTypes = [
            'finance_review'     => 'info',
            'payment_processing' => 'success',
            'paid'               => 'success',
            'rejected'           => 'error',
        ];

        try {
            if ($notifUserId) {
                SupplierNotification::create([
                    'user_id'     => $notifUserId,
                    'supplier_id' => $invoice->supplier_id,
                    'type'        => $notifTypes[$validated['status']] ?? 'info',
                    'status'      => 'unread',
                    'content'     => $statusMessages[$validated['status']] ?? "Invoice {$invoice->invoice_number} status updated.",
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Finance notification failed: ' . $e->getMessage());
        }

        try {
            $discountNote = $discount > 0
                ? "Discount/penalty deducted: RM " . number_format($discount, 2) . '. '
                : '';
            AuditLog::createLog(
                action:         'INVOICE_FINANCE_REVIEW',
                affectedRecord: "Finance reviewed Invoice {$invoice->invoice_number}: status {$oldStatus} → {$validated['status']}, {$discountNote}total=RM" . number_format($newTotal, 2) . ", reviewed_by=" . session('username'),
                vendorId:       $invoice->supplier_id,
                officerId:      session('user_id'),
                invoiceId:      $invoice->invoice_id,
            );
        } catch (\Throwable $e) {
            Log::error('Finance audit log failed: ' . $e->getMessage());
        }

        $statusLabel = ucwords(str_replace('_', ' ', $validated['status']));
        return back()->with('success', "Invoice {$invoice->invoice_number} updated to {$statusLabel}.");
    }

    // ── Invoice PDF download ──────────────────────────────────────────

    public function downloadPdf(int $id)
    {
        $invoice = Invoice::with(['deliveryOrder', 'supplier'])->findOrFail($id);

        $logoPath = public_path('images/ktmb-logo-transparent.png');
        $logoSrc  = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : asset('images/ktmb-logo-transparent.png');

        $pdf = Pdf::loadView('module3.invoices.partials.invoice-document', compact('invoice', 'logoSrc'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    // ── Payments ──────────────────────────────────────────────────────

    public function payments()
    {
        $invoices = Invoice::with(['supplier', 'deliveryOrder'])
            ->whereIn('status', ['payment_processing', 'paid'])
            ->orderByDesc('updated_at')
            ->get();

        $counts = [
            'payment_processing' => $invoices->where('status', 'payment_processing')->count(),
            'paid'               => $invoices->where('status', 'paid')->count(),
        ];

        return view('module4.finance.payments', compact('invoices', 'counts'));
    }

    // ── History ───────────────────────────────────────────────────────

    public function history()
    {
        $invoices = Invoice::with('supplier')
            ->whereIn('status', ['paid', 'rejected'])
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        return view('module4.finance.history', compact('invoices'));
    }
}
