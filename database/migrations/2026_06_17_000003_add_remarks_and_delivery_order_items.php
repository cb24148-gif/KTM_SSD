<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add remarks column to delivery_orders
        Schema::table('delivery_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('delivery_orders', 'remarks')) {
                $table->text('remarks')->nullable()->after('description');
            }
        });

        // Create delivery_order_items table
        if (!Schema::hasTable('delivery_order_items')) {
            Schema::create('delivery_order_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('delivery_order_id');
                $table->string('item_no', 50);
                $table->text('description');
                $table->integer('quantity')->default(1);
                $table->timestamps();

                $table->foreign('delivery_order_id')
                      ->references('do_id')
                      ->on('delivery_orders')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_order_items');

        Schema::table('delivery_orders', function (Blueprint $table) {
            if (Schema::hasColumn('delivery_orders', 'remarks')) {
                $table->dropColumn('remarks');
            }
        });
    }
};