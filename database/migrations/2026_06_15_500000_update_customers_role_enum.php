<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Normalise existing legacy role values before changing the enum
        DB::statement("UPDATE customers SET role = 'vendor'     WHERE role IN ('customer','user')");
        DB::statement("UPDATE customers SET role = 'reviewer'   WHERE role = 'manager'");

        DB::statement("
            ALTER TABLE customers
            MODIFY COLUMN role ENUM('admin','vendor','reviewer','finance','management')
            NOT NULL DEFAULT 'vendor'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE customers
            MODIFY COLUMN role ENUM('admin','manager','finance','vendor','customer','reviewer')
            NOT NULL DEFAULT 'vendor'
        ");
    }
};
