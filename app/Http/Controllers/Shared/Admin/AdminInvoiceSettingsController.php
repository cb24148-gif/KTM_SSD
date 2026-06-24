<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module3\Invoice;
use App\Models\Shared\Admin\SystemSetting;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminInvoiceSettingsController extends Controller
{
    public function index()
    {
        $submittedDos = DeliveryOrder::with(['supplier'])
            ->where('status', 'submitted')
            ->orderByDesc('created_at')
            ->get();

        $reviewerUsers = Customer::where('role', 'reviewer')
            ->where('status', 'active')
            ->orderBy('username')
            ->get();

        $submittedInvoices = Invoice::with(['deliveryOrder', 'supplier'])
            ->where('status', 'submitted')
            ->orderByDesc('created_at')
            ->get();

        $financeUsers = Customer::where('role', 'finance')
            ->where('status', 'active')
            ->orderBy('username')
            ->get();

        return view('shared.admin.manage-invoice.index', compact(
            'submittedDos', 'reviewerUsers', 'submittedInvoices', 'financeUsers'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'tax_name'             => 'required|string|max:20',
            'tax_rate'             => 'required|numeric|min:0|max:100',
            'currency_code'        => 'required|string|max:10',
            'currency_symbol'      => 'required|string|max:5',
            'currency_position'    => 'required|in:before,after',
            'invoice_penalty_rate' => 'required|numeric|min:0|max:100',
        ], [
            'tax_name.required'             => 'Tax Name is required.',
            'tax_rate.required'             => 'Tax Rate is required.',
            'tax_rate.numeric'              => 'Tax Rate must be a number.',
            'tax_rate.min'                  => 'Tax Rate cannot be negative.',
            'tax_rate.max'                  => 'Tax Rate cannot exceed 100%.',
            'currency_code.required'        => 'Currency Code is required.',
            'currency_symbol.required'      => 'Currency Symbol is required.',
            'currency_position.required'    => 'Symbol Position is required.',
            'invoice_penalty_rate.required' => 'Penalty Rate is required.',
            'invoice_penalty_rate.numeric'  => 'Penalty Rate must be a number.',
            'invoice_penalty_rate.min'      => 'Penalty Rate cannot be negative.',
            'invoice_penalty_rate.max'      => 'Penalty Rate cannot exceed 100%.',
        ]);

        $taxEnabled = $request->input('tax_enabled', '0') === '1' ? '1' : '0';

        $toSave = [
            'tax_name'             => ['label' => 'Tax Name',       'value' => $validated['tax_name']],
            'tax_rate'             => ['label' => 'Tax Rate',        'value' => (string) $validated['tax_rate']],
            'tax_enabled'          => ['label' => 'Tax Enabled',     'value' => $taxEnabled],
            'currency_code'        => ['label' => 'Currency Code',   'value' => $validated['currency_code']],
            'currency_symbol'      => ['label' => 'Currency Symbol', 'value' => $validated['currency_symbol']],
            'currency_position'    => ['label' => 'Symbol Position', 'value' => $validated['currency_position']],
            'invoice_penalty_rate' => ['label' => 'Penalty Rate',    'value' => (string) $validated['invoice_penalty_rate']],
        ];

        $changes = [];

        DB::transaction(function () use ($toSave, &$changes) {
            foreach ($toSave as $key => $info) {
                $prev = (string) SystemSetting::get($key, '');
                $new  = $info['value'];

                $changed = (is_numeric($prev) && is_numeric($new))
                    ? round((float) $prev, 4) !== round((float) $new, 4)
                    : trim($prev) !== trim($new);

                if ($changed) {
                    $changes[] = "{$info['label']}: {$prev} → {$new}";
                }

                SystemSetting::set($key, $new);
            }
        });

        if (!empty($changes)) {
            try {
                AuditLog::createLog(
                    action:         'ADMIN_INVOICE_SETTINGS_UPDATED',
                    affectedRecord: 'Admin updated Manage Invoice settings: ' . implode(', ', $changes) . '.',
                    officerId:      session('user_id'),
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Audit log for manage-invoice settings failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.manage-invoice.index')
            ->with('success', 'Invoice settings updated successfully.');
    }

    public function assignFinance(Request $request, int $id)
    {
        $validated = $request->validate([
            'finance_id' => 'required|integer|exists:customers,user_id',
        ]);

        $invoice = Invoice::with(['deliveryOrder', 'supplier'])->findOrFail($id);

        $finance = Customer::where('user_id', $validated['finance_id'])
            ->where('role', 'finance')
            ->where('status', 'active')
            ->firstOrFail();

        $invoice->staff_id = $finance->username;
        $invoice->save();

        // Notify the assigned finance officer
        try {
            SupplierNotification::create([
                'user_id'     => $finance->user_id,
                'supplier_id' => $invoice->supplier_id,
                'type'        => 'info',
                'status'      => 'unread',
                'content'     => "Invoice Assigned: You have been assigned to review Invoice {$invoice->invoice_number}"
                               . ($invoice->supplier ? " from {$invoice->supplier->supplier_name}" : '') . '.',
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Finance notification failed: ' . $e->getMessage());
        }

        // Notify the vendor (via the linked delivery order's user_id)
        try {
            $vendorUserId = $invoice->deliveryOrder?->user_id;
            if ($vendorUserId) {
                SupplierNotification::create([
                    'user_id'     => $vendorUserId,
                    'supplier_id' => $invoice->supplier_id,
                    'type'        => 'info',
                    'status'      => 'unread',
                    'content'     => "Your Invoice {$invoice->invoice_number} has been assigned to a KTM finance officer for review.",
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Vendor notification failed: ' . $e->getMessage());
        }

        // Audit log
        try {
            AuditLog::createLog(
                action:         'INVOICE_FINANCE_ASSIGNED',
                affectedRecord: "Invoice {$invoice->invoice_number} assigned to finance {$finance->username} by " . session('username'),
                vendorId:       $invoice->supplier_id,
                doId:           $invoice->do_id,
                invoiceId:      $invoice->invoice_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLog write failed: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => "Invoice {$invoice->invoice_number} assigned to {$finance->username}.",
                'assignee'   => $finance->username,
                'invoice_id' => $invoice->invoice_id,
            ]);
        }

        return back()->with('success', "Invoice {$invoice->invoice_number} assigned to finance officer {$finance->username}.");
    }
}
