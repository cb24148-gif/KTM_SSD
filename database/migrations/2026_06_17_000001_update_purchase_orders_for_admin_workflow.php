<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('purchase_orders', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('vendor_number');
            }
            if (!Schema::hasColumn('purchase_orders', 'document_path')) {
                $table->string('document_path', 500)->nullable()->after('description');
            }
            if (!Schema::hasColumn('purchase_orders', 'notes')) {
                $table->text('notes')->nullable()->after('document_path');
            }
            if (!Schema::hasColumn('purchase_orders', 'created_by')) {
                $table->string('created_by', 100)->nullable()->after('notes');
            }
        });

        // Step 1: expand enum to include both old and new values
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('active','closed','cancelled','draft','approved') NOT NULL DEFAULT 'active'");

        // Step 2: migrate data to new values
        DB::statement("UPDATE purchase_orders SET status = 'approved' WHERE status = 'active'");
        DB::statement("UPDATE purchase_orders SET status = 'cancelled' WHERE status = 'closed'");

        // Step 3: narrow enum to final set
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('draft','approved','cancelled') NOT NULL DEFAULT 'approved'");
    }

    public function down(): void
    {
        // Reverse enum update
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('active','closed','cancelled') NOT NULL DEFAULT 'active'");
        DB::statement("UPDATE purchase_orders SET status = 'active' WHERE status = 'approved'");
        DB::statement("UPDATE purchase_orders SET status = 'closed' WHERE status = 'draft'");

        Schema::table('purchase_orders', function (Blueprint $table) {
            foreach (['created_by', 'notes', 'document_path', 'supplier_id'] as $col) {
                if (Schema::hasColumn('purchase_orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};