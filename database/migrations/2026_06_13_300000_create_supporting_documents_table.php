<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('supporting_documents')) {
            Schema::create('supporting_documents', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_id');
                $table->unsignedBigInteger('user_id');
                $table->string('document_reference', 30)->nullable();
                $table->string('title', 200)->nullable();
                $table->text('file_path');
                $table->text('notes')->nullable();
                $table->enum('status', ['submitted', 'under_review', 'approved', 'rejected'])->default('submitted');
                $table->text('reason')->nullable();
                $table->string('reviewed_by', 100)->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->index('supplier_id');
                $table->index('status');
                $table->index('document_reference');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('supporting_documents');
    }
};
