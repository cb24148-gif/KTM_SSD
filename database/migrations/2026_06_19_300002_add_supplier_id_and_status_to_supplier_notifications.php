<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/*
 * Phase 2 ERD alignment — add supplier_id and status to supplier_notifications.
 *
 * ERD target: Notification entity has:
 *   - Supplier_id (FK to Supplier) — not previously on this table
 *   - Status ('read' / 'unread') — previously represented as boolean is_read
 *
 * The is_read column is preserved for backward compatibility.
 * status is populated from is_read: is_read=1 → 'read', is_read=0 → 'unread'.
 * Going forward, both columns are kept in sync by the NotificationService.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supplier_notifications', function (Blueprint $table) {
            // ERD: Notification.Supplier_id → FK to ktm_suppliers (cross-DB, no hard FK possible)
            if (!Schema::hasColumn('supplier_notifications', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('user_id');
            }

            // ERD: Notification.Status — string representation of read state
            if (!Schema::hasColumn('supplier_notifications', 'status')) {
                $table->string('status', 20)->default('unread')->after('supplier_id');
            }
        });

        // Backfill status from existing is_read values
        DB::table('supplier_notifications')->update([
            'status' => DB::raw("IF(is_read = 1, 'read', 'unread')"),
        ]);
    }

    public function down(): void
    {
        Schema::table('supplier_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('supplier_notifications', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('supplier_notifications', 'supplier_id')) {
                $table->dropColumn('supplier_id');
            }
        });
    }
};
