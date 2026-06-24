<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Link to the approved Delivery Order that generated this invoice
            $table->unsignedBigInteger('do_id')->nullable()->after('po_id');

            // Line-item fields (single-row model for prototype)
            $table->integer('quantity')->default(1)->after('description');
            $table->decimal('unit_price', 15, 2)->default(0)->after('quantity');

            // Additional financial fields
            // penalty: 1% of PO price if delivery was delayed
            $table->decimal('penalty', 15, 2)->default(0)->after('discount');
            // shipping: freight/handling charges, default 0
            $table->decimal('shipping', 15, 2)->default(0)->after('penalty');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['do_id', 'quantity', 'unit_price', 'penalty', 'shipping']);
        });
    }
};
