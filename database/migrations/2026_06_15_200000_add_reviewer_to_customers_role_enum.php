<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'reviewer' to the role ENUM while preserving all existing values.
        // MODIFY COLUMN is used for MariaDB/MySQL compatibility (no RENAME COLUMN).
        DB::statement("
            ALTER TABLE customers
            MODIFY COLUMN role ENUM('admin','manager','finance','vendor','customer','reviewer')
            NOT NULL DEFAULT 'vendor'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE customers
            MODIFY COLUMN role ENUM('admin','manager','finance','vendor','customer')
            NOT NULL DEFAULT 'vendor'
        ");
    }
};
