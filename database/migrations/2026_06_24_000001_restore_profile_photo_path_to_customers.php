<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('customers', 'profile_photo_path')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('profile_photo_path')->nullable()->after('last_login');
            });
        }
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('profile_photo_path');
        });
    }
};
