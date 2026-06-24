<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('delivery_orders', 'supporting_document_id')) {
                $table->unsignedBigInteger('supporting_document_id')->nullable()->after('po_document_link');
            }
            if (!Schema::hasColumn('delivery_orders', 'approved_reference_number')) {
                $table->string('approved_reference_number', 30)->nullable()->after('supporting_document_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            $drop = [];
            if (Schema::hasColumn('delivery_orders', 'supporting_document_id')) {
                $drop[] = 'supporting_document_id';
            }
            if (Schema::hasColumn('delivery_orders', 'approved_reference_number')) {
                $drop[] = 'approved_reference_number';
            }
            if (!empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }
};
