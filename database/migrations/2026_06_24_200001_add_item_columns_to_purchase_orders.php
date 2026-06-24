<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1 — Add item columns to purchase_orders
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('item_no', 50)->nullable()->after('notes');
            $table->text('item_description')->nullable()->after('item_no');
            $table->integer('item_quantity')->default(1)->after('item_description');
        });

        // Step 2 — Move first item per PO from purchase_order_items into purchase_orders
        $rows = DB::table('purchase_order_items')
                   ->orderBy('po_id')
                   ->orderBy('id')
                   ->get();

        $seen = [];
        foreach ($rows as $row) {
            if (isset($seen[$row->po_id])) {
                continue; // skip second+ items for same PO (safety guard)
            }
            $seen[$row->po_id] = true;

            DB::table('purchase_orders')
                ->where('po_id', $row->po_id)
                ->update([
                    'item_no'          => $row->item_no,
                    'item_description' => $row->description,
                    'item_quantity'    => $row->quantity,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn(['item_no', 'item_description', 'item_quantity']);
        });
    }
};
