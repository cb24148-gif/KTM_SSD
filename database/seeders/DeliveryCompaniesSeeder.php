<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeliveryCompaniesSeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'company_name'   => 'Keretapi Tanah Melayu Berhad (KTMB)',
                'contact_person' => 'KTMB Procurement Department',
                'email'          => 'procurement@ktmb.com.my',
                'phone'          => '+603-2267 1200',
                'address'        => 'Jalan Stesen Sentral 2, KL Sentral, 50470 Kuala Lumpur',
            ],
            [
                'company_name'   => 'KTMB Engineering & Maintenance',
                'contact_person' => 'Engineering Supplies Unit',
                'email'          => 'engineering@ktmb.com.my',
                'phone'          => '+603-2267 1300',
                'address'        => 'Jalan Stesen Sentral 2, KL Sentral, 50470 Kuala Lumpur',
            ],
            [
                'company_name'   => 'KTMB Operations Division',
                'contact_person' => 'Operations Manager',
                'email'          => 'operations@ktmb.com.my',
                'phone'          => '+603-2267 1400',
                'address'        => 'Jalan Stesen Sentral 2, KL Sentral, 50470 Kuala Lumpur',
            ],
        ];

        foreach ($companies as $company) {
            $exists = DB::table('delivery_companies')
                ->where('company_name', $company['company_name'])
                ->exists();
            if (!$exists) {
                DB::table('delivery_companies')->insert(array_merge($company, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        $this->command->info('Delivery companies seeded.');
    }
}
