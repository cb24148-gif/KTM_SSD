<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('invoices', 'receiving_company_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                // References delivery_companies.id — the KTMB branch/receiving location
                $table->unsignedBigInteger('receiving_company_id')->nullable()->after('do_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('invoices', 'receiving_company_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('receiving_company_id');
            });
        }
    }
};
