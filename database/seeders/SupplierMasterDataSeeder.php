<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Seeds supplier master data into the existing suppliers table (supplier_db)
 * and creates the matching login record in customers (main DB).
 *
 * Excel column mapping:
 *   SUPPLIERID            → vendor_number
 *   SUPPLIER_COMP_REG_NO  → company_reg_no
 *   SUPPLIER_COMP_NAME    → supplier_name
 *   SUPPLIER_CTC_NO       → phone
 *   SUPPLIER_CTC_PERSON   → contact_person
 *   SUPPLIER_EMAIL_ADD    → email
 *   SUPPLIER_EXPIRED_DATE → inactive_date
 *   SUPPLIER_CTC_STATUS   → status
 *
 * Safe to run multiple times — uses updateOrInsert on unique keys.
 * Does NOT delete existing data.
 *
 * Run with: php artisan db:seed --class=SupplierMasterDataSeeder
 */
class SupplierMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('=== Supplier Master Data Seeder ===');
        $this->command->info('Table: suppliers (supplier_db) + customers (main DB)');
        $this->command->info('');

        $this->seedVendorLogin();
        $this->seedSupplierMaster();

        $this->command->info('');
        $this->command->info('Seeder complete. No existing data was deleted.');
        $this->command->info('Login: vendor@ktm.com  |  Password: password123');
        $this->command->info('');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // 1. Vendor login — customers table (main database)
    //
    //    customers.role enum: admin | manager | user | customer
    //    Any role that is NOT admin or manager is redirected to the vendor portal
    //    by AuthenticationController::login.
    // ─────────────────────────────────────────────────────────────────────────
    private function seedVendorLogin(): void
    {
        // Read the actual email from the existing supplier record so the
        // customer login always matches whatever email is already in suppliers.
        $supplierEmail = DB::connection('supplier_db')
            ->table('suppliers')
            ->where('vendor_number', 'KTM-V-001')
            ->value('email');

        // Fall back to vendor@test.com if the supplier row exists but has no email
        $email = $supplierEmail ?: 'vendor@test.com';

        DB::table('customers')->updateOrInsert(
            ['email' => $email],
            [
                'username'      => 'vendor01',
                'email'         => $email,
                'password_hash' => Hash::make('password123'),
                'role'          => 'customer',    // non-admin/manager → vendor portal
                'status'        => 'active',
                'last_login'    => null,
                'updated_at'    => now(),
                'created_at'    => now(),
            ]
        );

        $this->command->info('✓ Vendor login (customers table)');
        $this->command->line("  username  : vendor01");
        $this->command->line("  email     : {$email}");
        $this->command->line('  password  : password123');
        $this->command->line('  role      : customer  (→ vendor portal)');
        $this->command->line('  status    : active');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // 2. Supplier master record — suppliers table (supplier_db)
    //
    //    All Oracle/Excel columns are mapped to existing suppliers columns.
    //    is_verified is included only if the column exists (added by migration
    //    2026_06_13_200001_add_is_verified_to_suppliers_table).
    // ─────────────────────────────────────────────────────────────────────────
    private function seedSupplierMaster(): void
    {
        // Preserve the email already stored in the suppliers table so we don't
        // break the link between suppliers.email and customers.email.
        $existingEmail = DB::connection('supplier_db')
            ->table('suppliers')
            ->where('vendor_number', 'KTM-V-001')
            ->value('email');

        $email = $existingEmail ?: 'vendor@test.com';

        $data = [
            // ── Excel column → suppliers column mapping ─────────────────
            'vendor_number'   => 'KTM-V-001',           // SUPPLIERID
            'company_reg_no'  => '123456-K',             // SUPPLIER_COMP_REG_NO
            'supplier_name'   => 'Test Vendor Sdn Bhd',  // SUPPLIER_COMP_NAME
            'phone'           => '+60 3-1234 5678',       // SUPPLIER_CTC_NO
            'contact_person'  => 'Ahmad bin Abdullah',    // SUPPLIER_CTC_PERSON
            'email'           => $email,                  // SUPPLIER_EMAIL_ADD (kept from existing record)
            'inactive_date'   => null,                    // SUPPLIER_EXPIRED_DATE  (null = no expiry)
            'status'          => 'active',                // SUPPLIER_CTC_STATUS
            // ── eDOIS-specific (not in Oracle Excel schema) ─────────────
            'billing_address' => 'No. 1, Jalan Vendor, 50000 Kuala Lumpur',
            // ── Timestamps ──────────────────────────────────────────────
            'updated_at'      => now(),
            'created_at'      => now(),
        ];

        // Add is_verified only when the column exists (requires migration to have run)
        if (Schema::connection('supplier_db')->hasColumn('suppliers', 'is_verified')) {
            $data['is_verified'] = true;
            $this->command->line('  is_verified column found — will set to true');
        } else {
            $this->command->warn('  is_verified column not found — run migrate first to add it');
        }

        DB::connection('supplier_db')->table('suppliers')->updateOrInsert(
            ['vendor_number' => 'KTM-V-001'],   // match key — vendor_number is unique
            $data
        );

        $this->command->info('✓ Supplier master record (suppliers table on supplier_db)');
        $this->command->line('  vendor_number  : KTM-V-001          ← SUPPLIERID');
        $this->command->line('  company_reg_no : 123456-K            ← SUPPLIER_COMP_REG_NO');
        $this->command->line('  supplier_name  : Test Vendor Sdn Bhd ← SUPPLIER_COMP_NAME');
        $this->command->line('  phone          : +60 3-1234 5678     ← SUPPLIER_CTC_NO');
        $this->command->line('  contact_person : Ahmad bin Abdullah  ← SUPPLIER_CTC_PERSON');
        $this->command->line("  email          : {$email}      ← SUPPLIER_EMAIL_ADD (preserved)");
        $this->command->line('  inactive_date  : null                ← SUPPLIER_EXPIRED_DATE');
        $this->command->line('  status         : active              ← SUPPLIER_CTC_STATUS');
    }
}
