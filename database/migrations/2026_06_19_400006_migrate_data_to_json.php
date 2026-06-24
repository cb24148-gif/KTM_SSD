<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * ERD Phase 3 — Data migration to JSON columns.
 *
 * Populates all new ERD columns from legacy tables before the legacy tables are dropped.
 * Safe to re-run: uses UPDATE ... WHERE column IS NULL to only fill empty rows.
 *
 * Order:
 *   1. delivery_orders.receiving_company_* from delivery_companies
 *   2. delivery_orders.po_amount/status/* from purchase_orders
 *   3. delivery_orders.delivery_items_json from delivery_order_items
 *   4. invoices.invoice_items_json from invoice_items + delivery_order_items
 *   5. invoices.issue_date = invoices.intro_date
 *   6. audit_logs ← vendor_registry_logs (719 rows)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Receiving company columns from delivery_companies ──────────
        if (\Illuminate\Support\Facades\Schema::hasTable('delivery_companies')) {
            $dos = DB::table('delivery_orders')
                ->whereNotNull('customer_company_id')
                ->whereNull('receiving_company_name')
                ->get(['do_id', 'customer_company_id']);

            foreach ($dos as $do) {
                $company = DB::table('delivery_companies')
                    ->where('id', $do->customer_company_id)
                    ->first();
                if ($company) {
                    DB::table('delivery_orders')
                        ->where('do_id', $do->do_id)
                        ->update([
                            'receiving_company_name'    => $company->company_name,
                            'receiving_company_email'   => $company->email,
                            'receiving_company_phone'   => $company->phone,
                            'receiving_company_address' => $company->address,
                        ]);
                }
            }
        }

        // ── 2. PO snapshot columns from purchase_orders ───────────────────
        if (\Illuminate\Support\Facades\Schema::hasTable('purchase_orders')) {
            $dos = DB::table('delivery_orders')
                ->whereNotNull('po_number')
                ->whereNull('po_amount')
                ->get(['do_id', 'po_number']);

            foreach ($dos as $do) {
                $po = DB::table('purchase_orders')
                    ->where('po_number', $do->po_number)
                    ->first();
                if ($po) {
                    DB::table('delivery_orders')
                        ->where('do_id', $do->do_id)
                        ->update([
                            'po_amount'      => $po->amount,
                            'po_status'      => $po->status,
                            'po_issued_date' => $po->issued_date,
                            'po_expiry_date' => $po->expiry_date,
                        ]);
                }
            }
        }

        // ── 3. delivery_items_json from delivery_order_items ─────────────
        if (\Illuminate\Support\Facades\Schema::hasTable('delivery_order_items')) {
            $dos = DB::table('delivery_orders')
                ->whereNull('delivery_items_json')
                ->pluck('do_id');

            foreach ($dos as $doId) {
                $items = DB::table('delivery_order_items')
                    ->where('delivery_order_id', $doId)
                    ->orderBy('item_no')
                    ->get(['item_no', 'description', 'quantity'])
                    ->toArray();

                if (!empty($items)) {
                    DB::table('delivery_orders')
                        ->where('do_id', $doId)
                        ->update(['delivery_items_json' => json_encode($items)]);
                }
            }
        }

        // ── 4. invoice_items_json from invoice_items ──────────────────────
        if (\Illuminate\Support\Facades\Schema::hasTable('invoice_items')) {
            $invoices = DB::table('invoices')
                ->whereNull('invoice_items_json')
                ->pluck('inventory_id');

            foreach ($invoices as $invoiceId) {
                $invItems = DB::table('invoice_items')
                    ->where('invoice_id', $invoiceId)
                    ->orderBy('item_no')
                    ->get()
                    ->toArray();

                if (!empty($invItems)) {
                    $jsonItems = array_map(function ($item) {
                        return [
                            'item_no'     => $item->item_no,
                            'description' => $item->description,
                            'uom'         => $item->uom ?? 'EA',
                            'quantity'    => $item->quantity,
                            'unit_price'  => $item->unit_price,
                            'amount'      => $item->amount,
                        ];
                    }, $invItems);

                    DB::table('invoices')
                        ->where('inventory_id', $invoiceId)
                        ->update(['invoice_items_json' => json_encode($jsonItems)]);
                }
            }
        }

        // ── 5. issue_date = intro_date ────────────────────────────────────
        DB::table('invoices')
            ->whereNull('issue_date')
            ->whereNotNull('intro_date')
            ->update(['issue_date' => DB::raw('DATE(intro_date)')]);

        // ── 6. vendor_registry_logs → audit_logs.details_json ────────────
        if (\Illuminate\Support\Facades\Schema::hasTable('vendor_registry_logs')) {
            $logs = DB::table('vendor_registry_logs')->get();

            foreach ($logs as $log) {
                $existsAlready = DB::table('audit_logs')
                    ->where('action', 'vendor_registry:' . ($log->action ?? 'unknown'))
                    ->where('timestamp', $log->logged_at ?? null)
                    ->where('user_id', $log->user_id ?? null)
                    ->exists();

                if (!$existsAlready) {
                    DB::table('audit_logs')->insert([
                        'action'          => 'vendor_registry:' . ($log->action ?? 'unknown'),
                        'affected_record' => $log->vendor_email ?? 'unknown',
                        'timestamp'       => $log->logged_at ?? now(),
                        'supplier_id'     => $log->supplier_id ?? null,
                        'do_id'           => null,
                        'officer_id'      => $log->user_id ?? null,
                        'invoice_id'      => null,
                        'user_id'         => $log->user_id ?? null,
                        'details_json'    => json_encode([
                            'action'       => $log->action ?? null,
                            'vendor_email' => $log->vendor_email ?? null,
                            'result'       => $log->result ?? null,
                            'details'      => $log->details ?? null,
                            'ip_address'   => $log->ip_address ?? null,
                            'logged_at'    => $log->logged_at ?? null,
                        ]),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Clear JSON columns (data can be restored from original tables if they still exist)
        DB::table('delivery_orders')->update([
            'delivery_items_json'       => null,
            'receiving_company_name'    => null,
            'receiving_company_email'   => null,
            'receiving_company_phone'   => null,
            'receiving_company_address' => null,
            'po_amount'                 => null,
            'po_status'                 => null,
            'po_issued_date'            => null,
            'po_expiry_date'            => null,
        ]);

        DB::table('invoices')->update([
            'invoice_items_json' => null,
            'issue_date'         => null,
        ]);

        DB::table('audit_logs')
            ->where('action', 'like', 'vendor_registry:%')
            ->delete();

        DB::table('audit_logs')->update(['details_json' => null]);
    }
};
