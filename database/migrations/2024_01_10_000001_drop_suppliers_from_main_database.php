<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Remove suppliers table from the main ktm_edois database.
 * Suppliers now live exclusively in ktm_suppliers (supplier_db connection).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Disable FK checks so we can drop safely
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Drop any FK referencing suppliers (audit_logs, delivery_orders, invoices)
        $fkChecks = [
            'audit_logs'      => 'audit_logs_supplier_id_foreign',
            'delivery_orders' => 'delivery_orders_supplier_id_foreign',
            'invoices'        => 'invoices_supplier_id_foreign',
        ];

        foreach ($fkChecks as $tbl => $fkName) {
            if (Schema::hasTable($tbl)) {
                try {
                    Schema::table($tbl, fn($t) => $t->dropForeign($fkName));
                } catch (\Throwable) {
                    // FK may not exist — that's fine
                }
            }
        }

        Schema::dropIfExists('suppliers');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        // Recreate the original suppliers table if rolling back
        Schema::create('suppliers', function ($table) {
            $table->id('supplier_id');
            $table->string('supplier_name');
            $table->string('vendor_number')->unique();
            $table->text('billing_address')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->timestamp('inactive_date')->nullable();
            $table->timestamps();
        });
    }
};
