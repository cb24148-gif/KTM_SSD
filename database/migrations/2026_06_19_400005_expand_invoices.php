<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * ERD Phase 3 — Add ERD attributes to invoices.
 *
 * Adds:
 *   invoice_items_json — denormalised invoice line items (replaces invoice_items table)
 *   issue_date         — ERD attribute alias for intro_date
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'invoice_items_json')) {
                $table->json('invoice_items_json')->nullable()->after('description');
            }
            if (!Schema::hasColumn('invoices', 'issue_date')) {
                $table->date('issue_date')->nullable()->after('invoice_items_json');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            foreach (['invoice_items_json', 'issue_date'] as $col) {
                if (Schema::hasColumn('invoices', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
