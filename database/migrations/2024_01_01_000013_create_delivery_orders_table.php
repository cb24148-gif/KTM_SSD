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
        Schema::create('delivery_orders', function (Blueprint $table) {
            $table->id('do_id');
            $table->string('do_number')->unique();
            $table->string('po_number')->unique();
            $table->string('staff_id');
            $table->timestamp('do_date');
            $table->string('proof_link')->nullable();
            $table->enum('status', ['pending', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->text('reason')->nullable();
            $table->string('created_by');
            $table->timestamp('created_date')->useCurrent();
            $table->foreignId('user_id')->constrained('customers', 'user_id');
            $table->foreignId('supplier_id')->constrained('suppliers', 'supplier_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_orders');
    }
};
