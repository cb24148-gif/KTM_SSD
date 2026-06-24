<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id('inventory_id');
            $table->string('invoice_number')->unique();
            $table->timestamp('intro_date');
            $table->decimal('total', 15, 2);
            $table->decimal('tax', 15, 2);
            $table->enum('status', ['draft', 'approved', 'completed', 'cancelled'])->default('draft');
            $table->text('description')->nullable();
            $table->decimal('discount', 15, 2)->default(0);
            $table->string('staff_id');
            $table->decimal('subtotal', 15, 2);
            $table->string('credit_zone')->nullable();
            $table->text('reason')->nullable();
            $table->string('po_id');
            $table->string('created_id');
            $table->foreignId('supplier_id')->constrained('suppliers', 'supplier_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
