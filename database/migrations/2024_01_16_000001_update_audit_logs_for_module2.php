<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Original version used MySQL 8.0 RENAME COLUMN which is not supported on
 * MariaDB < 10.5. Replaced with a safe approach: keep existing column names
 * (supplier_id, user_id) and just add the missing do_id / invoice_id columns.
 * The AuditLog model has been updated to use the actual DB column names.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('audit_logs', 'do_id')) {
                $table->unsignedBigInteger('do_id')->nullable()->after('supplier_id');
            }
            if (!Schema::hasColumn('audit_logs', 'invoice_id')) {
                $table->unsignedBigInteger('invoice_id')->nullable()->after('do_id');
            }
            if (!Schema::hasColumn('audit_logs', 'officer_id')) {
                $table->unsignedBigInteger('officer_id')->nullable()->after('invoice_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            foreach (['do_id', 'invoice_id', 'officer_id'] as $col) {
                if (Schema::hasColumn('audit_logs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
