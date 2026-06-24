<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('supplier_notifications')) {
            Schema::create('supplier_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->text('message');
                $table->string('type', 30)->default('info');
                $table->string('do_number', 50)->nullable();
                $table->string('link', 500)->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('created_at')->nullable();
                $table->index(['user_id', 'is_read']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_notifications');
    }
};
