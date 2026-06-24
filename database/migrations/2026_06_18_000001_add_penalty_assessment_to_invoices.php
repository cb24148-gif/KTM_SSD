<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Finance-controlled delay assessment fields
            if (!Schema::hasColumn('invoices', 'is_delayed')) {
                $table->boolean('is_delayed')->nullable()->default(false)->after('penalty');
            }
            if (!Schema::hasColumn('invoices', 'penalty_rate')) {
                $table->decimal('penalty_rate', 5, 4)->nullable()->after('is_delayed');
            }
            if (!Schema::hasColumn('invoices', 'penalty_assessed_by')) {
                $table->string('penalty_assessed_by', 100)->nullable()->after('penalty_rate');
            }
            if (!Schema::hasColumn('invoices', 'penalty_assessed_at')) {
                $table->timestamp('penalty_assessed_at')->nullable()->after('penalty_assessed_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            foreach (['is_delayed', 'penalty_rate', 'penalty_assessed_by', 'penalty_assessed_at'] as $col) {
                if (Schema::hasColumn('invoices', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
