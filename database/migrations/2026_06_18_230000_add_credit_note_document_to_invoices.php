<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('invoices', 'credit_note_document')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('credit_note_document', 500)->nullable()->after('discount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('invoices', 'credit_note_document')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('credit_note_document');
            });
        }
    }
};
