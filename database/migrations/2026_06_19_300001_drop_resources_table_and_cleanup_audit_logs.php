<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Phase 1 ERD cleanup — drop the unused resources table.
 *
 * Why safe:
 * - resources table has 0 rows and is never queried by any controller or service.
 * - audit_logs.resource_id is not in AuditLog::$fillable and is never set by createLog().
 * - The only remaining reference was the FK constraint and the resource() relationship
 *   method on AuditLog (removed in the same commit).
 *
 * ERD target: AuditLog entity has no resource_id attribute.
 * Backup saved to: resources_backup_2026-06-19.sql
 */
return new class extends Migration
{
    public function up(): void
    {
        // Drop FK first, then the column, then the table it referenced
        if (Schema::hasTable('audit_logs')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                // Drop the foreign key constraint
                try {
                    $table->dropForeign('audit_logs_resource_id_foreign');
                } catch (\Throwable $e) {
                    // Constraint may already be absent — continue
                }

                // Drop the now-orphaned column
                if (Schema::hasColumn('audit_logs', 'resource_id')) {
                    $table->dropColumn('resource_id');
                }
            });
        }

        // Drop the resources table
        Schema::dropIfExists('resources');
    }

    public function down(): void
    {
        // Recreate resources table
        if (!Schema::hasTable('resources')) {
            Schema::create('resources', function (Blueprint $table) {
                $table->bigIncrements('resource_id');
                $table->string('resource_name');
                $table->text('description')->nullable();
                $table->string('resource_type')->nullable();
                $table->string('status')->nullable();
                $table->timestamps();
            });
        }

        // Restore resource_id column and FK on audit_logs
        if (Schema::hasTable('audit_logs') && !Schema::hasColumn('audit_logs', 'resource_id')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->unsignedBigInteger('resource_id')->nullable()->after('user_id');
                $table->foreign('resource_id')
                      ->references('resource_id')
                      ->on('resources')
                      ->nullOnDelete();
            });
        }
    }
};
