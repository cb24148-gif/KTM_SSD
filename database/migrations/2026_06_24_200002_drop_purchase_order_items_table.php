<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropForeign(['po_id']);
        });

        Schema::dropIfExists('purchase_order_items');
    }

    public function down(): void
    {
        // Intentionally left empty — dropping this table is a one-way migration.
        // Restore from backup if needed: ktm_edois_backup_before_drop_poi.sql
    }
};
