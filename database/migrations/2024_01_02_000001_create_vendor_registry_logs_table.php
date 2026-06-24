<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_registry_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 60);                          // fetch | verify | status_check | login_check
            $table->string('vendor_email')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable(); // null if not found
            $table->unsignedBigInteger('user_id')->nullable();     // logged-in customer id
            $table->string('result', 30);                          // success | not_found | inactive | suspended
            $table->text('details')->nullable();                   // JSON extra context
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('logged_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_registry_logs');
    }
};
