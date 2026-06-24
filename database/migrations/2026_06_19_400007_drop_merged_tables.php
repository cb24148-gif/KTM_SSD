<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/*
 * ERD Phase 3 — Drop tables whose data has been merged into ERD entities.
 *
 * Dropped (data fully migrated to JSON columns before this runs):
 *   delivery_order_items  → delivery_orders.delivery_items_json
 *   invoice_items         → invoices.invoice_items_json
 *   vendor_registry_logs  → audit_logs.details_json
 *   delivery_companies    → delivery_orders.receiving_company_* (inline columns)
 *
 * Also cleans up:
 *   delivery_orders.customer_company_id (FK column, no longer needed)
 *   invoices.receiving_company_id (FK column, no longer needed)
 *
 * Kept as infrastructure (not ERD entities but required for workflow):
 *   purchase_orders, purchase_order_items, po_submissions, supporting_documents, system_settings
 */
return new class extends Migration
{
    public function up(): void
    {
        // Disable FK checks so we can drop columns and tables without constraint order issues
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // ── Drop customer_company_id from delivery_orders ─────────────────
        if (Schema::hasTable('delivery_orders') && Schema::hasColumn('delivery_orders', 'customer_company_id')) {
            Schema::table('delivery_orders', function (Blueprint $table) {
                $table->dropColumn('customer_company_id');
            });
        }

        // ── Drop receiving_company_id from invoices ───────────────────────
        if (Schema::hasTable('invoices') && Schema::hasColumn('invoices', 'receiving_company_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('receiving_company_id');
            });
        }

        // ── Drop merged tables ────────────────────────────────────────────
        Schema::dropIfExists('delivery_order_items');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('vendor_registry_logs');
        Schema::dropIfExists('delivery_companies');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        // Recreate delivery_companies
        if (!Schema::hasTable('delivery_companies')) {
            Schema::create('delivery_companies', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('company_name', 200);
                $table->string('contact_person', 100)->nullable();
                $table->string('email', 200)->nullable();
                $table->string('phone', 100)->nullable();
                $table->text('address')->nullable();
                $table->string('status', 20)->default('active');
                $table->timestamps();
            });
        }

        // Restore customer_company_id on delivery_orders
        if (Schema::hasTable('delivery_orders') && !Schema::hasColumn('delivery_orders', 'customer_company_id')) {
            Schema::table('delivery_orders', function (Blueprint $table) {
                $table->unsignedBigInteger('customer_company_id')->nullable()->after('supplier_id');
            });
        }

        // Restore receiving_company_id on invoices
        if (Schema::hasTable('invoices') && !Schema::hasColumn('invoices', 'receiving_company_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->unsignedBigInteger('receiving_company_id')->nullable()->after('do_id');
            });
        }

        // Recreate delivery_order_items
        if (!Schema::hasTable('delivery_order_items')) {
            Schema::create('delivery_order_items', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('delivery_order_id');
                $table->string('item_no', 50)->nullable();
                $table->text('description')->nullable();
                $table->integer('quantity')->default(1);
                $table->string('uom', 20)->nullable();
                $table->timestamps();
            });
        }

        // Recreate invoice_items
        if (!Schema::hasTable('invoice_items')) {
            Schema::create('invoice_items', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('invoice_id');
                $table->unsignedBigInteger('delivery_order_item_id')->nullable();
                $table->string('item_no', 50)->nullable();
                $table->text('description')->nullable();
                $table->string('uom', 20)->nullable();
                $table->integer('quantity')->default(1);
                $table->decimal('unit_price', 15, 2)->default(0);
                $table->decimal('amount', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        // Recreate vendor_registry_logs
        if (!Schema::hasTable('vendor_registry_logs')) {
            Schema::create('vendor_registry_logs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('action', 100)->nullable();
                $table->string('vendor_email', 200)->nullable();
                $table->string('result', 50)->nullable();
                $table->text('details')->nullable();
                $table->string('ip_address', 50)->nullable();
                $table->unsignedBigInteger('supplier_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamp('logged_at')->nullable();
            });
        }
    }
};
