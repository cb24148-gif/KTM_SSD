<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            [
                'po_number'       => 'PO-2026-00123',
                'ktm_project_ref' => 'KTM-PROJ-LRT3-001',
                'description'     => 'Supply of LRT3 signalling components — Phase 1',
                'vendor_number'   => 'KTM-V-001',
                'amount'          => 125000.00,
                'status'          => 'active',
                'issued_date'     => '2026-06-01',
                'expiry_date'     => '2026-12-31',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'po_number'       => 'PO-2025-00089',
                'ktm_project_ref' => 'KTM-PROJ-ETS-002',
                'description'     => 'Supply of ETS spare parts — Batch 2',
                'vendor_number'   => 'KTM-V-001',
                'amount'          => 48500.00,
                'status'          => 'closed',
                'issued_date'     => '2025-11-15',
                'expiry_date'     => '2026-03-31',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ];

        foreach ($rows as $row) {
            DB::table('purchase_orders')
                ->insertOrIgnore($row);
        }
    }

    public function down(): void
    {
        DB::table('purchase_orders')
            ->whereIn('po_number', ['PO-2026-00123', 'PO-2025-00089'])
            ->delete();
    }
};
