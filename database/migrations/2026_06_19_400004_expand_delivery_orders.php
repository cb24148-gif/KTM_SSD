<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * ERD Phase 3 — Add ERD attributes to delivery_orders.
 *
 * Adds:
 *   delivery_items_json — denormalised DO items (replaces delivery_order_items table)
 *   receiving_company_* — inline company fields (replaces FK to delivery_companies)
 *   po_amount/status/issued_date/expiry_date — PO snapshot fields
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('delivery_orders', 'delivery_items_json')) {
                $table->json('delivery_items_json')->nullable()->after('delivery_address');
            }
            if (!Schema::hasColumn('delivery_orders', 'receiving_company_name')) {
                $table->string('receiving_company_name', 200)->nullable()->after('delivery_items_json');
            }
            if (!Schema::hasColumn('delivery_orders', 'receiving_company_email')) {
                $table->string('receiving_company_email', 200)->nullable()->after('receiving_company_name');
            }
            if (!Schema::hasColumn('delivery_orders', 'receiving_company_phone')) {
                $table->string('receiving_company_phone', 100)->nullable()->after('receiving_company_email');
            }
            if (!Schema::hasColumn('delivery_orders', 'receiving_company_address')) {
                $table->text('receiving_company_address')->nullable()->after('receiving_company_phone');
            }
            if (!Schema::hasColumn('delivery_orders', 'po_amount')) {
                $table->decimal('po_amount', 15, 2)->nullable()->after('receiving_company_address');
            }
            if (!Schema::hasColumn('delivery_orders', 'po_status')) {
                $table->string('po_status', 20)->nullable()->after('po_amount');
            }
            if (!Schema::hasColumn('delivery_orders', 'po_issued_date')) {
                $table->date('po_issued_date')->nullable()->after('po_status');
            }
            if (!Schema::hasColumn('delivery_orders', 'po_expiry_date')) {
                $table->date('po_expiry_date')->nullable()->after('po_issued_date');
            }
        });
    }

    public function down(): void
    {
        $cols = [
            'delivery_items_json',
            'receiving_company_name', 'receiving_company_email',
            'receiving_company_phone', 'receiving_company_address',
            'po_amount', 'po_status', 'po_issued_date', 'po_expiry_date',
        ];

        Schema::table('delivery_orders', function (Blueprint $table) use ($cols) {
            foreach ($cols as $col) {
                if (Schema::hasColumn('delivery_orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
