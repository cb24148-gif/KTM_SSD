<?php

namespace App\Http\Controllers\Module3;

use App\Http\Controllers\Controller;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;
use App\Models\Shared\AuditLog;
use App\Models\Shared\Admin\SystemSetting;
use App\Models\Shared\SupplierNotification;
use App\Models\Module1\Customer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    private function getVendor(): ?Vendor
    {
        return Vendor::where('email', session('email'))->first();
    }

    private function generateInvoiceNumber(): string
    {
        $year  = now()->year;
        $month = now()->format('m');
        $count = Invoice::whereYear('created_at', $year)->count() + 1;
        return sprintf('INV-%d%s-%04d', $year, $month, $count);
    }

    private function computeTotal(float $subtotal, float $tax, float $discount): float
    {
        return round($subtotal + $tax - $discount, 2);
    }

    private function writeAuditLog(string $action, string $record, ?int $supplierId, ?int $doId, ?int $invoiceId): void
    {
        try {
            AuditLog::createLog(
                action:         $action,
                affectedRecord: $record,
                vendorId:       $supplierId,
                doId:           $doId,
                officerId:      session('user_id'),
                invoiceId:      $invoiceId,
            );
        } catch (\Throwable $e) {
            Log::error('AuditLog write failed: ' . $e->getMessage());
        }
    }

    // ── Index ─────────────────────────────────────────────────────────

    public function index()
    {
        $vendor = $this->getVendor();

        $invoices = $vendor
            ? Invoice::with('deliveryOrder')
                ->where('supplier_id', $vendor->supplier_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $counts = [
            'all'       => $invoices->count(),
            'draft'     => $invoices->where('status', 'draft')->count(),
            'submitted' => $invoices->where('status', 'submitted')->count(),
            'paid'      => $invoices->where('status', 'paid')->count(),
        ];

        return view('module3.vendor.index', compact('vendor', 'invoices', 'counts'));
    }

    // ── New invoice — pick approved DO ────────────────────────────────

    public function newInvoice()
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may create invoices.');
        }

        $approvedDos = DeliveryOrder::where('supplier_id', $vendor->supplier_id)
            ->where('status', 'approved')
            ->whereDoesntHave('invoice')
            ->whereNotNull('proof_link')
            ->orderByDesc('created_date')
            ->get();

        return view('module3.vendor.new', compact('vendor', 'approvedDos'));
    }

    // ── Create invoice form — after selecting DO ──────────────────────

    public function create(Request $request)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may create invoices.');
        }

        $doId = $request->query('do_id');
        $do   = DeliveryOrder::where('do_id', $doId)
            ->where('supplier_id', $vendor->supplier_id)
            ->where('status', 'approved')
            ->whereDoesntHave('invoice')
            ->firstOrFail();

        $suggestedNumber = $this->generateInvoiceNumber();
        $taxRate         = (float) SystemSetting::get('tax_rate', 6);
        $taxEnabled      = SystemSetting::get('tax_enabled', '1') === '1';

        return view('module3.vendor.create', compact('vendor', 'do', 'suggestedNumber', 'taxRate', 'taxEnabled'));
    }

    // ── Store (draft / preview / submit) ─────────────────────────────

    public function store(Request $request)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may create invoices.');
        }

        $action = $request->input('_action', 'submit');

        if (in_array($action, ['draft', 'preview'], true)) {
            $validated = $request->validate([
                'do_id'       => 'required|integer|exists:delivery_orders,do_id',
                'description' => 'nullable|string|max:2000',
                'subtotal'    => 'nullable|numeric|min:0',
                'tax'         => 'nullable|numeric|min:0',
                'discount'    => 'nullable|numeric|min:0',
                'credit_note' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        } else {
            $validated = $request->validate([
                'do_id'       => 'required|integer|exists:delivery_orders,do_id',
                'description' => 'required|string|max:2000',
                'subtotal'    => 'required|numeric|min:0',
                'tax'         => 'required|numeric|min:0',
                'discount'    => 'nullable|numeric|min:0',
                'credit_note' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ], [
                'description.required' => 'Description / scope of services is required.',
                'subtotal.required'    => 'Subtotal is required.',
            ]);
        }

        $do = DeliveryOrder::where('do_id', $validated['do_id'])
            ->where('supplier_id', $vendor->supplier_id)
            ->where('status', 'approved')
            ->whereDoesntHave('invoice')
            ->firstOrFail();

        $invoiceNumber = $this->generateInvoiceNumber();
        $issueDate     = now()->toDateString();

        $subtotal = (float) ($validated['subtotal'] ?? 0);
        $tax      = (float) ($validated['tax'] ?? 0);
        $discount = (float) ($validated['discount'] ?? 0);

        if ($discount > $subtotal + $tax) {
            return back()
                ->withErrors(['discount' => 'Discount cannot exceed Subtotal + Tax.'])
                ->withInput();
        }

        $total    = $this->computeTotal($subtotal, $tax, $discount);

        // Encode unit prices alongside description text to persist per-item prices
        $unitPrices  = array_map('floatval', $request->input('unit_prices', []));
        $descText    = $validated['description'] ?? '';
        $descEncoded = json_encode(['text' => $descText, 'unit_prices' => $unitPrices]);

        $creditNotePath = null;
        if ($request->hasFile('credit_note')) {
            $creditNotePath = $request->file('credit_note')->store('invoices/credit_notes', 'public');
        }

        // ── Save as Draft ─────────────────────────────────────────────
        if (in_array($action, ['draft', 'preview'], true)) {
            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'issue_date'     => $issueDate,
                'do_id'          => $do->do_id,
                'supplier_id'    => $vendor->supplier_id,
                'description'    => $descEncoded,
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'discount'       => $discount,
                'total'          => $total,
                'credit_note'    => $creditNotePath,
                'status'         => 'draft',
                'staff_id'       => 'PENDING',
            ]);

            $this->writeAuditLog(
                'INVOICE_DRAFTED',
                "Vendor saved draft Invoice {$invoice->invoice_number} for DO {$do->do_number}",
                $vendor->supplier_id,
                $do->do_id,
                $invoice->invoice_id,
            );

            if ($action === 'preview') {
                return redirect()->route('vendor.invoice.pdf', $invoice->invoice_id);
            }

            return redirect()->route('vendor.invoice.show', $invoice->invoice_id)
                ->with('success', "Invoice {$invoice->invoice_number} saved as draft. You can edit and submit it when ready.");
        }

        // ── Submit to Finance ─────────────────────────────────────────
        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'issue_date'     => $issueDate,
            'do_id'          => $do->do_id,
            'supplier_id'    => $vendor->supplier_id,
            'description'    => $descEncoded,
            'subtotal'       => $subtotal,
            'tax'            => $tax,
            'discount'       => $discount,
            'total'          => $total,
            'credit_note'    => $creditNotePath,
            'status'         => 'submitted',
            'staff_id'       => 'PENDING',
        ]);

        $this->writeAuditLog(
            'INVOICE_SUBMITTED',
            "Vendor submitted Invoice {$invoice->invoice_number} for DO {$do->do_number} — Total: RM " . number_format($total, 2),
            $vendor->supplier_id,
            $do->do_id,
            $invoice->invoice_id,
        );

        SupplierNotification::create([
            'user_id'     => session('user_id'),
            'supplier_id' => $vendor->supplier_id,
            'type'        => 'success',
            'status'      => 'unread',
            'content'     => "Invoice Submitted: Invoice {$invoice->invoice_number} submitted for finance review — Total: RM " . number_format($total, 2) . '.',
            'created_at'  => now(),
        ]);

        try {
            $financeUsers = Customer::where('role', 'finance')->where('status', 'active')->get();
            foreach ($financeUsers as $fin) {
                SupplierNotification::create([
                    'user_id'     => $fin->user_id,
                    'supplier_id' => $vendor->supplier_id,
                    'type'        => 'info',
                    'status'      => 'unread',
                    'content'     => "New Invoice Requires Review: Invoice {$invoice->invoice_number} from {$vendor->supplier_name} — RM " . number_format($total, 2) . '.',
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Finance invoice notification failed: ' . $e->getMessage());
        }

        return redirect()->route('vendor.invoice.index')
            ->with('success', "Invoice {$invoice->invoice_number} submitted successfully and is pending finance review.");
    }

    // ── Edit Draft ───────────────────────────────────────────────────

    public function edit(int $id)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may edit invoices.');
        }

        $invoice = Invoice::with('deliveryOrder')
            ->where('invoice_id', $id)
            ->where('supplier_id', $vendor->supplier_id)
            ->where('status', 'draft')
            ->firstOrFail();

        $do         = $invoice->deliveryOrder;
        $taxRate    = (float) SystemSetting::get('tax_rate', 6);
        $taxEnabled = SystemSetting::get('tax_enabled', '1') === '1';

        return view('module3.vendor.create', compact('vendor', 'do', 'invoice', 'taxRate', 'taxEnabled'));
    }

    // ── Update Draft ─────────────────────────────────────────────────

    public function update(int $id, Request $request)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may edit invoices.');
        }

        $invoice = Invoice::with('deliveryOrder')
            ->where('invoice_id', $id)
            ->where('supplier_id', $vendor->supplier_id)
            ->where('status', 'draft')
            ->firstOrFail();

        $action = $request->input('_action', 'draft');

        if (in_array($action, ['draft', 'preview'], true)) {
            $validated = $request->validate([
                'description' => 'nullable|string|max:2000',
                'subtotal'    => 'nullable|numeric|min:0',
                'tax'         => 'nullable|numeric|min:0',
                'discount'    => 'nullable|numeric|min:0',
                'credit_note' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        } else {
            $validated = $request->validate([
                'description' => 'required|string|max:2000',
                'subtotal'    => 'required|numeric|min:0',
                'tax'         => 'required|numeric|min:0',
                'discount'    => 'nullable|numeric|min:0',
                'credit_note' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ], [
                'description.required' => 'Description / scope of services is required.',
                'subtotal.required'    => 'Subtotal is required.',
            ]);
        }

        $subtotal = (float) ($validated['subtotal'] ?? $invoice->subtotal ?? 0);
        $tax      = (float) ($validated['tax']      ?? $invoice->tax      ?? 0);
        $discount = (float) ($validated['discount'] ?? 0);

        if ($discount > $subtotal + $tax) {
            return back()
                ->withErrors(['discount' => 'Discount cannot exceed Subtotal + Tax.'])
                ->withInput();
        }

        $total = $this->computeTotal($subtotal, $tax, $discount);

        // Encode unit prices alongside description text to persist per-item prices
        $unitPrices  = array_map('floatval', $request->input('unit_prices', []));
        $descText    = $validated['description'] ?? $invoice->description; // accessor returns plain text
        $descEncoded = json_encode(['text' => $descText, 'unit_prices' => $unitPrices]);

        $creditNotePath = $invoice->credit_note;
        if ($request->hasFile('credit_note')) {
            $creditNotePath = $request->file('credit_note')->store('invoices/credit_notes', 'public');
        }

        $newStatus = in_array($action, ['draft', 'preview'], true) ? 'draft' : 'submitted';

        $invoice->update([
            'description' => $descEncoded,
            'subtotal'    => $subtotal,
            'tax'         => $tax,
            'discount'    => $discount,
            'total'       => $total,
            'credit_note' => $creditNotePath,
            'status'      => $newStatus,
        ]);

        $do = $invoice->deliveryOrder;

        $this->writeAuditLog(
            $newStatus === 'submitted' ? 'INVOICE_SUBMITTED' : 'INVOICE_DRAFT_UPDATED',
            "Vendor updated Invoice {$invoice->invoice_number} for DO {$do?->do_number} — Total: RM " . number_format($total, 2),
            $vendor->supplier_id,
            $do?->do_id,
            $invoice->invoice_id,
        );

        if ($action === 'preview') {
            return redirect()->route('vendor.invoice.pdf', $invoice->invoice_id);
        }

        if ($newStatus === 'submitted') {
            SupplierNotification::create([
                'user_id'     => session('user_id'),
                'supplier_id' => $vendor->supplier_id,
                'type'        => 'success',
                'status'      => 'unread',
                'content'     => "Invoice Submitted: Invoice {$invoice->invoice_number} submitted for finance review — Total: RM " . number_format($total, 2) . '.',
                'created_at'  => now(),
            ]);

            try {
                $financeUsers = Customer::where('role', 'finance')->where('status', 'active')->get();
                foreach ($financeUsers as $fin) {
                    SupplierNotification::create([
                        'user_id'     => $fin->user_id,
                        'supplier_id' => $vendor->supplier_id,
                        'type'        => 'info',
                        'status'      => 'unread',
                        'content'     => "New Invoice Requires Review: Invoice {$invoice->invoice_number} from {$vendor->supplier_name} — RM " . number_format($total, 2) . '.',
                        'created_at'  => now(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::error('Finance invoice notification failed: ' . $e->getMessage());
            }

            return redirect()->route('vendor.invoice.index')
                ->with('success', "Invoice {$invoice->invoice_number} submitted successfully and is pending finance review.");
        }

        return redirect()->route('vendor.invoice.show', $invoice->invoice_id)
            ->with('success', "Draft Invoice {$invoice->invoice_number} updated successfully.");
    }

    // ── Submit Draft ──────────────────────────────────────────────────

    public function submitDraft(int $id)
    {
        $vendor = $this->getVendor();

        $invoice = Invoice::with('deliveryOrder')
            ->where('invoice_id', $id)
            ->where('supplier_id', $vendor?->supplier_id)
            ->where('status', 'draft')
            ->firstOrFail();

        $invoice->status = 'submitted';
        $invoice->save();

        $do    = $invoice->deliveryOrder;
        $total = (float) $invoice->total;

        $this->writeAuditLog(
            'INVOICE_SUBMITTED',
            "Vendor submitted draft Invoice {$invoice->invoice_number} for DO {$do?->do_number} — Total: RM " . number_format($total, 2),
            $vendor->supplier_id,
            $do?->do_id,
            $invoice->invoice_id,
        );

        SupplierNotification::create([
            'user_id'     => session('user_id'),
            'supplier_id' => $vendor->supplier_id,
            'type'        => 'success',
            'status'      => 'unread',
            'content'     => "Invoice Submitted: Invoice {$invoice->invoice_number} submitted for finance review — Total: RM " . number_format($total, 2) . '.',
            'created_at'  => now(),
        ]);

        try {
            $financeUsers = Customer::where('role', 'finance')->where('status', 'active')->get();
            foreach ($financeUsers as $fin) {
                SupplierNotification::create([
                    'user_id'     => $fin->user_id,
                    'supplier_id' => $vendor->supplier_id,
                    'type'        => 'info',
                    'status'      => 'unread',
                    'content'     => "New Invoice Requires Review: Invoice {$invoice->invoice_number} from {$vendor->supplier_name} — RM " . number_format($total, 2) . '.',
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Finance invoice notification failed: ' . $e->getMessage());
        }

        return redirect()->route('vendor.invoice.show', $id)
            ->with('success', "Invoice {$invoice->invoice_number} submitted successfully and is pending finance review.");
    }

    // ── Show ──────────────────────────────────────────────────────────

    public function show(int $id)
    {
        $vendor = $this->getVendor();

        $invoice = Invoice::with('deliveryOrder')
            ->where('invoice_id', $id)
            ->where('supplier_id', $vendor?->supplier_id)
            ->firstOrFail();

        return view('module3.vendor.show', compact('vendor', 'invoice'));
    }

    // ── PDF download ──────────────────────────────────────────────────

    public function downloadPdf(int $id)
    {
        $role = session('role');
        if (!in_array($role, ['vendor', 'finance', 'admin', 'management'])) {
            abort(403);
        }

        $invoice = Invoice::with(['deliveryOrder', 'supplier'])->findOrFail($id);

        if ($role === 'vendor') {
            $vendor = $this->getVendor();
            if (!$vendor || $invoice->supplier_id !== $vendor->supplier_id) {
                abort(403);
            }
        }

        $pdf = Pdf::loadView('module3.invoices.partials.invoice-document', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    // ── Preview PDF inline ────────────────────────────────────────────

    public function previewPdf(int $id)
    {
        $role = session('role');
        if (!in_array($role, ['vendor', 'finance', 'admin', 'management'])) {
            abort(403);
        }

        $invoice = Invoice::with(['deliveryOrder', 'supplier'])->findOrFail($id);

        if ($role === 'vendor') {
            $vendor = $this->getVendor();
            if (!$vendor || $invoice->supplier_id !== $vendor->supplier_id) {
                abort(403);
            }
        }

        $pdf = Pdf::loadView('module3.invoices.partials.invoice-document', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("invoice-{$invoice->invoice_number}.pdf");
    }
}
