<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Safe to add: checked — no duplicate do_id values exist in invoices table.
        // NULL values are exempt from unique checks in MySQL, so invoices without a DO are unaffected.
        if (!$this->indexExists('invoices', 'invoices_do_id_unique')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->unique('do_id', 'invoices_do_id_unique');
            });
        }
    }

    public function down(): void
    {
        if ($this->indexExists('invoices', 'invoices_do_id_unique')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropUnique('invoices_do_id_unique');
            });
        }
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $indexes = \DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
        return count($indexes) > 0;
    }
};
