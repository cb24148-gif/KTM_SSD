<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds test data for Module 2: Purchase Orders + Delivery Orders.
 *
 * Safe to run multiple times — uses updateOrInsert on unique keys.
 * Does NOT delete existing data.
 *
 * Run with: php artisan db:seed --class=Module2TestDataSeeder
 */
class Module2TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('=== Module 2 Test Data Seeder ===');

        $this->seedVendorLogin();
        $this->seedSupplierProfile();
        $this->seedPurchaseOrders();

        $this->command->info('');
        $this->command->info('Done. Login: vendor@ktm.com / password123');
        $this->command->info('');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // 1. Vendor login — customers table (main database)
    // ─────────────────────────────────────────────────────────────────────────

    private function seedVendorLogin(): void
    {
        // customers.role enum: admin | manager | user | customer
        // Any role that is NOT admin or manager is routed to the vendor portal
        // (see AuthenticationController::login — redirect logic).
        DB::table('customers')->updateOrInsert(
            ['email' => 'vendor@ktm.com'],
            [
                'username'      => 'vendor01',
                'email'         => 'vendor@ktm.com',
                'password_hash' => Hash::make('password123'),
                'role'          => 'customer',
                'status'        => 'active',
                'last_login'    => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]
        );

        $this->command->info('✓ Vendor login created/updated');
        $this->command->line('  Table     : customers (main DB)');
        $this->command->line('  Username  : vendor01');
        $this->command->line('  Email     : vendor@ktm.com');
        $this->command->line('  Password  : password123');
        $this->command->line('  Role      : customer (→ vendor portal)');
        $this->command->line('  Status    : active');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // 2. Supplier profile — suppliers table (supplier_db database)
    //    Linked to the vendor login by matching email address.
    // ─────────────────────────────────────────────────────────────────────────

    private function seedSupplierProfile(): void
    {
        DB::connection('supplier_db')->table('suppliers')->updateOrInsert(
            ['vendor_number' => 'KTM-V-001'],
            [
                'vendor_number'   => 'KTM-V-001',
                'company_reg_no'  => '202001012345',
                'supplier_name'   => 'Test Vendor Sdn Bhd',
                'billing_address' => 'No. 25, Jalan Industri, Kuala Lumpur',
                'contact_person'  => 'Ahmad Rahman',
                'phone'           => '012-3456789',
                'email'           => 'vendor@ktm.com',   // must match customers.email
                'status'          => 'active',
                'inactive_date'   => null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]
        );

        $this->command->info('✓ Supplier profile created/updated');
        $this->command->line('  Table         : suppliers (supplier_db)');
        $this->command->line('  Supplier Name : Test Vendor Sdn Bhd');
        $this->command->line('  Vendor Number : KTM-V-001');
        $this->command->line('  Email         : vendor@ktm.com');
        $this->command->line('  Status        : active');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // 3. Purchase Orders — purchase_orders table (main database)
    //    Linked to the supplier via vendor_number = 'KTM-V-001'.
    //
    //    PO status enum: active | closed | cancelled
    //    Mapping: "open" → active  |  "paid" → closed
    // ─────────────────────────────────────────────────────────────────────────

    private function seedPurchaseOrders(): void
    {
        $purchaseOrders = [
            // PO 1 — Available (status: active = "open")
            [
                'po_number'       => 'PO-2026-00123',
                'ktm_project_ref' => 'KTM-PROJ-LRT3-001',
                'description'     => 'Supply of LRT3 signalling components — Phase 1',
                'vendor_number'   => 'KTM-V-001',
                'amount'          => 1500.00,
                'status'          => 'active',   // "open" in requirement → active in enum
                'issued_date'     => '2026-06-13',
                'expiry_date'     => '2026-12-31',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            // PO 2 — Available (status: active = "open")
            [
                'po_number'       => 'PO-2026-00124',
                'ktm_project_ref' => 'KTM-PROJ-ETS-002',
                'description'     => 'Maintenance spare parts for ETS fleet — Batch 3',
                'vendor_number'   => 'KTM-V-001',
                'amount'          => 2300.00,
                'status'          => 'active',   // "open" → active
                'issued_date'     => '2026-06-13',
                'expiry_date'     => '2026-12-31',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            // PO 3 — Not Available (status: closed = "paid")
            [
                'po_number'       => 'PO-2026-00125',
                'ktm_project_ref' => 'KTM-PROJ-KOMUTER-003',
                'description'     => 'Komuter station renovation materials — Batch 2',
                'vendor_number'   => 'KTM-V-001',
                'amount'          => 980.00,
                'status'          => 'closed',   // "paid" → closed (no paid in enum)
                'issued_date'     => '2026-06-13',
                'expiry_date'     => '2026-12-31',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ];

        foreach ($purchaseOrders as $po) {
            DB::table('purchase_orders')->updateOrInsert(
                ['po_number' => $po['po_number']],
                $po
            );

            $available = $po['status'] === 'active' ? '✓ Available' : '✗ Not Available';
            $this->command->info("✓ PO {$po['po_number']} — {$available}");
            $this->command->line("  Ref    : {$po['ktm_project_ref']}");
            $this->command->line("  Amount : RM " . number_format($po['amount'], 2));
            $this->command->line("  Status : {$po['status']}");
        }

        $this->command->info('✓ Purchase Orders seeded (3 total — 2 active, 1 closed)');
    }
}
