<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('system_settings')->insertOrIgnore([
            [
                'key'        => 'invoice_tax_rate',
                'value'      => '6',
                'group'      => 'invoice',
                'label'      => 'Invoice Tax Rate (%)',
                'type'       => 'number',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key'        => 'invoice_penalty_rate',
                'value'      => '1',
                'group'      => 'invoice',
                'label'      => 'Invoice Penalty Rate (%)',
                'type'       => 'number',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('system_settings')
            ->whereIn('key', ['invoice_tax_rate', 'invoice_penalty_rate'])
            ->delete();
    }
};
