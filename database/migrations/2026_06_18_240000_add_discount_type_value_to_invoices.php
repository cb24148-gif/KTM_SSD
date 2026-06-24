<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'discount_type')) {
                $table->string('discount_type', 20)->default('none')->after('discount');
            }
            if (!Schema::hasColumn('invoices', 'discount_value')) {
                $table->decimal('discount_value', 15, 4)->default(0)->after('discount_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'discount_value')) {
                $table->dropColumn('discount_value');
            }
            if (Schema::hasColumn('invoices', 'discount_type')) {
                $table->dropColumn('discount_type');
            }
        });
    }
};
