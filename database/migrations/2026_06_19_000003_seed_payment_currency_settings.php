<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('system_settings')->insertOrIgnore([
            [
                'key'        => 'invoice_next_number',
                'value'      => '1',
                'group'      => 'invoice',
                'label'      => 'Next Invoice Sequence Number',
                'type'       => 'number',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'invoice_default_payment_terms',
                'value'      => '30 Days',
                'group'      => 'invoice',
                'label'      => 'Default Payment Terms',
                'type'       => 'select',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'invoice_default_due_days',
                'value'      => '30',
                'group'      => 'invoice',
                'label'      => 'Default Due Days',
                'type'       => 'number',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'invoice_default_currency',
                'value'      => 'MYR',
                'group'      => 'invoice',
                'label'      => 'Default Invoice Currency',
                'type'       => 'select',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('system_settings')->whereIn('key', [
            'invoice_next_number',
            'invoice_default_payment_terms',
            'invoice_default_due_days',
            'invoice_default_currency',
        ])->delete();
    }
};
