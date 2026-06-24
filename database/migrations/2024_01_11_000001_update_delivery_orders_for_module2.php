<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Expand enum to hold BOTH old and new values simultaneously
        DB::statement("ALTER TABLE delivery_orders MODIFY COLUMN status
            ENUM('pending','shipped','delivered','cancelled','draft','submitted','under_review','approved','rejected')
            NOT NULL DEFAULT 'pending'");

        // 2. Map old statuses to new workflow statuses
        DB::statement("UPDATE delivery_orders SET status = 'submitted'    WHERE status = 'pending'");
        DB::statement("UPDATE delivery_orders SET status = 'under_review' WHERE status = 'shipped'");
        DB::statement("UPDATE delivery_orders SET status = 'approved'     WHERE status = 'delivered'");
        DB::statement("UPDATE delivery_orders SET status = 'rejected'     WHERE status = 'cancelled'");

        // 3. Narrow enum to new workflow values only
        DB::statement("ALTER TABLE delivery_orders MODIFY COLUMN status
            ENUM('draft','submitted','under_review','approved','rejected')
            NOT NULL DEFAULT 'submitted'");

        // 3. Fix do_date — remove ON UPDATE behaviour, change to DATE
        DB::statement("ALTER TABLE delivery_orders MODIFY COLUMN do_date DATE NULL");

        // 4. Remove unique constraint on po_number (one PO can have multiple DOs)
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->dropUnique('delivery_orders_po_number_unique');
        });

        // 5. Add missing columns
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->string('ktm_project_reference', 200)->nullable()->after('po_number');
            $table->string('do_link', 500)->nullable()->after('proof_link')
                  ->comment('Uploaded DO document file path');
            $table->text('description')->nullable()->after('reason')
                  ->comment('Vendor notes — separate from rejection reason');
            $table->timestamp('submitted_at')->nullable()->after('created_date');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->dropColumn(['ktm_project_reference', 'do_link', 'description', 'submitted_at']);
        });

        DB::statement("ALTER TABLE delivery_orders MODIFY COLUMN status
            ENUM('pending','shipped','delivered','cancelled')
            NOT NULL DEFAULT 'pending'");

        DB::statement("ALTER TABLE delivery_orders MODIFY COLUMN do_date
            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");

        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->unique('po_number');
        });
    }
};
