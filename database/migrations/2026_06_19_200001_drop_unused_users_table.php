<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Drop the unused `users` table.
 *
 * KTM eDOIS uses the `customers` table and App\Models\Module1\Customer
 * for all authentication and user management. The `users` table is the
 * default Laravel scaffold table that was never populated or used by
 * any custom application code.
 *
 * Prerequisites confirmed before running this migration:
 * - users table had 0 rows
 * - No foreign keys reference users.id
 * - No controller, middleware, or service queries this table
 * - config/auth.php updated to use Customer::class
 * - DatabaseSeeder no longer references User::factory()
 * - UserFactory.php archived to _archive_unused_review/factories/
 * - Backup saved to users_backup_2026-06-19.sql
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('users');
    }

    public function down(): void
    {
        // Restore users table from backup: users_backup_2026-06-19.sql
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }
};
