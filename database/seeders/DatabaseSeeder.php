<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\Module2TestDataSeeder;
use Database\Seeders\SupplierMasterDataSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Laravel scaffold User::factory() removed — KTM eDOIS uses Customer model (customers table)
        // See _archive_unused_review/factories/UserFactory.php for the archived factory

        $this->call([
            SupplierMasterDataSeeder::class,
            Module2TestDataSeeder::class,
        ]);
    }
}
