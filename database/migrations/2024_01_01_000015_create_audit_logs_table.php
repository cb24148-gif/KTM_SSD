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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id('audit_log_id');
            $table->string('action');
            $table->string('affected_record')->nullable();
            $table->timestamp('timestamp')->useCurrent();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers', 'supplier_id');
            $table->string('po_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('customers', 'user_id');
            $table->foreignId('resource_id')->nullable()->constrained('resources', 'resource_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
