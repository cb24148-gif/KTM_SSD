<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * ERD Phase 3 — Add details_json to audit_logs.
 *
 * ERD: AuditLog entity has Details attribute (rich structured data).
 * This enables vendor_registry_logs to be merged in as audit entries
 * with their full detail payload stored as JSON.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('audit_logs') && !Schema::hasColumn('audit_logs', 'details_json')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->json('details_json')->nullable()->after('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('audit_logs') && Schema::hasColumn('audit_logs', 'details_json')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->dropColumn('details_json');
            });
        }
    }
};
