<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds is_verified boolean column to the suppliers table in ktm_suppliers (supplier_db).
 *
 * All other Excel columns (SUPPLIERID, SUPPLIER_COMP_REG_NO, SUPPLIER_COMP_NAME,
 * SUPPLIER_CTC_NO, SUPPLIER_CTC_PERSON, SUPPLIER_EMAIL_ADD, SUPPLIER_EXPIRED_DATE,
 * SUPPLIER_CTC_STATUS) are already present in the suppliers table.
 *
 * This migration is safe to run on an existing table — it checks for the column
 * before adding it, so re-running will not cause an error.
 */
return new class extends Migration
{
    protected $connection = 'supplier_db';

    public function up(): void
    {
        if (!Schema::connection('supplier_db')->hasColumn('suppliers', 'is_verified')) {
            Schema::connection('supplier_db')->table('suppliers', function (Blueprint $table) {
                $table->boolean('is_verified')
                      ->default(true)
                      ->after('status')
                      ->comment('KTM verification flag — true if supplier has been verified by KTM procurement');
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('supplier_db')->hasColumn('suppliers', 'is_verified')) {
            Schema::connection('supplier_db')->table('suppliers', function (Blueprint $table) {
                $table->dropColumn('is_verified');
            });
        }
    }
};
