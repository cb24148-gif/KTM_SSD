<?php

namespace Database\Seeders;

use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RestrictedVendorSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Login account (main DB → customers table) ──────────────────
        // status = 'active' so the vendor CAN log in.
        // The supplier record (below) carries the 'restricted' flag that blocks submissions.
        Customer::updateOrCreate(
            ['email' => 'restricted.vendor@ktm.com'],
            [
                'username'      => 'restrictedvendor01',
                'email'         => 'restricted.vendor@ktm.com',
                'password_hash' => Hash::make('Restricted123!'),
                'role'          => 'vendor',
                'status'        => 'active',
            ]
        );

        $this->command->info('  ✓ Customer login account created: restrictedvendor01 (active)');

        // ── 2. Supplier record (supplier_db → suppliers table) ─────────────
        // status = 'restricted' → Vendor::isActive() returns false →
        // CheckVendorActive middleware blocks all submission routes and
        // redirects to vendor.restricted page.
        Vendor::updateOrCreate(
            ['email' => 'restricted.vendor@ktm.com'],
            [
                'vendor_number'  => 'KTM-V-RESTRICTED-001',
                'supplier_name'  => 'Restricted Test Vendor',
                'contact_person' => 'Restricted Vendor User',
                'phone'          => '0123456789',
                'email'          => 'restricted.vendor@ktm.com',
                'status'         => 'restricted',
            ]
        );

        $this->command->info('  ✓ Supplier record created: KTM-V-RESTRICTED-001 (status: restricted)');
        $this->command->info('');
        $this->command->info('  Login credentials:');
        $this->command->info('    Username : restrictedvendor01');
        $this->command->info('    Password : Restricted123!');
        $this->command->info('    Email    : restricted.vendor@ktm.com');
        $this->command->info('');
        $this->command->info('  Behaviour:');
        $this->command->info('    - Vendor CAN log in (customer.status = active)');
        $this->command->info('    - Vendor CANNOT submit POs, DOs, or Invoices (supplier.status = restricted)');
        $this->command->info('    - Vendor is redirected to /vendor/restricted on submission attempts');
        $this->command->info('    - Profile and Status pages remain accessible');
    }
}
