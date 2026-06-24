<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('purchase_orders')) {
            Schema::create('purchase_orders', function (Blueprint $table) {
                $table->id('po_id');
                $table->string('po_number', 50)->unique();
                $table->string('ktm_project_ref', 200)->nullable();
                $table->text('description')->nullable();
                $table->string('vendor_number', 25)->nullable();
                $table->unsignedBigInteger('supplier_id')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->enum('status', ['draft', 'approved', 'cancelled'])->default('approved');
                $table->date('issued_date')->nullable();
                $table->date('expiry_date')->nullable();
                $table->string('document_path', 500)->nullable();
                $table->text('notes')->nullable();
                $table->string('created_by', 100)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('purchase_order_items')) {
            Schema::create('purchase_order_items', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('po_id');
                $table->string('item_no', 50);
                $table->text('description');
                $table->integer('quantity')->default(1);
                $table->timestamps();

                $table->foreign('po_id')
                      ->references('po_id')
                      ->on('purchase_orders')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
    }
};
