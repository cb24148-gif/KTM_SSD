<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');        // customer.user_id who receives it
            $table->string('message');
            $table->string('type', 20)->default('info');  // info | success | warning | error
            $table->string('link', 500)->nullable();       // deep-link to the related record
            $table->string('do_number', 50)->nullable();   // quick reference
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_notifications');
    }
};
