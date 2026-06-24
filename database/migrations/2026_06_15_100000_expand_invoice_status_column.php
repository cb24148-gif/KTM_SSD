<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Expand status to varchar(50) to support finance workflow statuses.
        // Existing values (draft, approved, completed, cancelled) are preserved.
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'draft'");
    }

    public function down(): void
    {
        // Remove finance-specific statuses before reverting column type
        DB::statement("UPDATE invoices SET status = 'draft' WHERE status NOT IN ('draft','approved','completed','cancelled')");
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('draft','approved','completed','cancelled') NOT NULL DEFAULT 'draft'");
    }
};
