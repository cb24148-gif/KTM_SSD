<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/*
 * ERD Phase 3 — Rename supplier_notifications → notifications.
 *
 * ERD entity is named "Notification". The old table name was implementation-specific.
 * Also adds read_at timestamp (ERD attribute) alongside the boolean is_read.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Rename table
        if (Schema::hasTable('supplier_notifications') && !Schema::hasTable('notifications')) {
            DB::statement('RENAME TABLE supplier_notifications TO notifications');
        }

        // Add read_at timestamp
        if (Schema::hasTable('notifications') && !Schema::hasColumn('notifications', 'read_at')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->timestamp('read_at')->nullable()->after('is_read');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('notifications') && !Schema::hasTable('supplier_notifications')) {
            DB::statement('RENAME TABLE notifications TO supplier_notifications');
        }

        if (Schema::hasTable('supplier_notifications') && Schema::hasColumn('supplier_notifications', 'read_at')) {
            Schema::table('supplier_notifications', function (Blueprint $table) {
                $table->dropColumn('read_at');
            });
        }
    }
};
