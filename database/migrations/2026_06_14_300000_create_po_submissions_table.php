<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('po_submissions')) {
            Schema::create('po_submissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_id');
                $table->unsignedBigInteger('user_id');
                $table->text('file_path');
                $table->text('notes')->nullable();
                $table->string('po_number', 30)->nullable();
                $table->enum('status', ['submitted', 'under_review', 'approved', 'rejected'])
                      ->default('submitted');
                $table->text('reason')->nullable();
                $table->string('reviewed_by', 100)->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->index(['supplier_id', 'status', 'po_number']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('po_submissions');
    }
};
