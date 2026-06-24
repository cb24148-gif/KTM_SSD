<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. suppliers: rename id → supplier_id, drop unused cols ──────────
        DB::statement('ALTER TABLE suppliers DROP PRIMARY KEY, CHANGE COLUMN `id` `supplier_id` BIGINT UNSIGNED AUTO_INCREMENT NOT NULL, ADD PRIMARY KEY (`supplier_id`)');
        DB::statement('ALTER TABLE suppliers DROP COLUMN IF EXISTS `supplier_id_ext`');
        DB::statement('ALTER TABLE suppliers DROP COLUMN IF EXISTS `company_reg_no`');
        DB::statement('ALTER TABLE suppliers DROP COLUMN IF EXISTS `is_verified`');

        // ── 2. customers: remove profile_photo_path ──────────────────────────
        DB::statement('ALTER TABLE customers DROP COLUMN IF EXISTS `profile_photo_path`');

        // ── 3. delivery_orders: convert draft → submitted, simplify cols ──────
        DB::statement("UPDATE delivery_orders SET status = 'submitted' WHERE status = 'draft'");
        DB::statement("ALTER TABLE delivery_orders MODIFY COLUMN `status` ENUM('submitted','under_review','approved','rejected') NOT NULL DEFAULT 'submitted'");

        foreach ([
            'po_submission_id', 'po_document_link', 'supporting_document_id',
            'approved_reference_number', 'ktm_project_reference', 'do_date',
            'submitted_at', 'remarks', 'description', 'delivery_address',
            'delivery_items_json', 'receiving_company_name', 'receiving_company_email',
            'receiving_company_phone', 'receiving_company_address',
            'po_amount', 'po_status', 'po_issued_date', 'po_expiry_date', 'quantity',
        ] as $col) {
            DB::statement("ALTER TABLE delivery_orders DROP COLUMN IF EXISTS `{$col}`");
        }

        // ── 4. invoices: rename PK, rename credit_note, remove cols ───────────
        DB::statement("UPDATE invoices SET status = 'submitted' WHERE status = 'draft'");
        DB::statement('ALTER TABLE invoices DROP PRIMARY KEY, CHANGE COLUMN `inventory_id` `invoice_id` BIGINT UNSIGNED AUTO_INCREMENT NOT NULL, ADD PRIMARY KEY (`invoice_id`)');
        DB::statement('ALTER TABLE invoices CHANGE COLUMN `credit_note_document` `credit_note` VARCHAR(500) NULL');

        foreach ([
            'intro_date', 'invoice_items_json', 'tax_rate', 'discount_type',
            'discount_value', 'penalty', 'is_delayed', 'penalty_rate',
            'penalty_assessed_by', 'penalty_assessed_at', 'shipping', 'credit_zone',
            'submitted_at', 'reviewed_by', 'reviewed_at', 'created_id',
            'po_id', 'quantity', 'unit_price', 'user_id',
        ] as $col) {
            DB::statement("ALTER TABLE invoices DROP COLUMN IF EXISTS `{$col}`");
        }

        // ── 5. audit_logs: remove officer_id, details_json, po_id, timestamps ─
        foreach (['officer_id', 'details_json', 'po_id', 'created_at', 'updated_at'] as $col) {
            DB::statement("ALTER TABLE audit_logs DROP COLUMN IF EXISTS `{$col}`");
        }

        // ── 6. notifications: add content, rename PK, remove old cols ─────────
        DB::statement('ALTER TABLE notifications ADD COLUMN IF NOT EXISTS `content` TEXT NULL AFTER `type`');
        DB::statement("UPDATE notifications SET content = CONCAT_WS(': ', COALESCE(title,''), COALESCE(message,'')) WHERE content IS NULL OR content = ''");
        DB::statement("UPDATE notifications SET status = 'unread' WHERE is_read = 0 OR is_read IS NULL OR status IS NULL OR status = ''");
        DB::statement("UPDATE notifications SET status = 'read'   WHERE is_read = 1");
        DB::statement('ALTER TABLE notifications DROP PRIMARY KEY, CHANGE COLUMN `id` `notification_id` BIGINT UNSIGNED AUTO_INCREMENT NOT NULL, ADD PRIMARY KEY (`notification_id`)');

        foreach (['title', 'message', 'link', 'do_number', 'is_read', 'read_at'] as $col) {
            DB::statement("ALTER TABLE notifications DROP COLUMN IF EXISTS `{$col}`");
        }

        // ── 7. Drop old business tables ────────────────────────────────────────
        // Drop FK before dropping parent table
        if (Schema::hasTable('purchase_order_items')) {
            try {
                DB::statement('ALTER TABLE purchase_order_items DROP FOREIGN KEY purchase_order_items_po_id_foreign');
            } catch (\Throwable) {}
        }

        foreach (['purchase_order_items', 'purchase_orders', 'po_submissions', 'supporting_documents'] as $tbl) {
            DB::statement("DROP TABLE IF EXISTS `{$tbl}`");
        }
    }

    public function down(): void
    {
        // Intentionally not reversible — restore from ktm_edois_backup_2026_06_19.sql
    }
};
