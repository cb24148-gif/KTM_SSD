<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->string('label', 150);
            $table->string('type', 30)->default('text'); // text, number, boolean, textarea, select
            $table->timestamps();
        });

        // Alter customers role enum to include all roles
        DB::statement("ALTER TABLE customers MODIFY COLUMN role ENUM('admin','manager','finance','vendor','customer') NOT NULL DEFAULT 'customer'");

        // Seed default settings
        $defaults = [
            // Invoice Numbering
            ['key' => 'invoice_prefix',       'value' => 'INV',        'group' => 'invoice',  'label' => 'Invoice Number Prefix',        'type' => 'text'],
            ['key' => 'invoice_padding',       'value' => '4',          'group' => 'invoice',  'label' => 'Sequence Padding (digits)',     'type' => 'number'],
            ['key' => 'invoice_start',         'value' => '1',          'group' => 'invoice',  'label' => 'Starting Sequence Number',     'type' => 'number'],
            ['key' => 'invoice_year_reset',    'value' => '1',          'group' => 'invoice',  'label' => 'Reset Sequence Each Year',     'type' => 'boolean'],
            ['key' => 'do_prefix',             'value' => 'DO',         'group' => 'invoice',  'label' => 'Delivery Order Prefix',        'type' => 'text'],

            // Company Information
            ['key' => 'company_name',          'value' => 'Keretapi Tanah Melayu Berhad', 'group' => 'company', 'label' => 'Company Name',     'type' => 'text'],
            ['key' => 'company_address',       'value' => 'Jalan Sultan Hishamuddin, 50621 Kuala Lumpur', 'group' => 'company', 'label' => 'Address', 'type' => 'textarea'],
            ['key' => 'company_phone',         'value' => '+603-2267-1200', 'group' => 'company', 'label' => 'Phone Number',              'type' => 'text'],
            ['key' => 'company_email',         'value' => 'procurement@ktmb.com.my', 'group' => 'company', 'label' => 'Official Email',    'type' => 'text'],
            ['key' => 'company_reg_no',        'value' => '197001001297 (12376-U)', 'group' => 'company', 'label' => 'Registration No.',   'type' => 'text'],
            ['key' => 'company_website',       'value' => 'https://www.ktmb.com.my', 'group' => 'company', 'label' => 'Website URL',       'type' => 'text'],

            // Tax & Currency
            ['key' => 'tax_name',              'value' => 'SST',        'group' => 'tax',      'label' => 'Tax Name',                     'type' => 'text'],
            ['key' => 'tax_rate',              'value' => '6',          'group' => 'tax',      'label' => 'Default Tax Rate (%)',          'type' => 'number'],
            ['key' => 'tax_enabled',           'value' => '1',          'group' => 'tax',      'label' => 'Enable Tax on Invoices',       'type' => 'boolean'],
            ['key' => 'currency_code',         'value' => 'MYR',        'group' => 'tax',      'label' => 'Currency Code',                'type' => 'text'],
            ['key' => 'currency_symbol',       'value' => 'RM',         'group' => 'tax',      'label' => 'Currency Symbol',              'type' => 'text'],
            ['key' => 'currency_position',     'value' => 'before',     'group' => 'tax',      'label' => 'Symbol Position',              'type' => 'select'],

            // Email Templates
            ['key' => 'email_sender_name',     'value' => 'KTM eDOIS',  'group' => 'email',    'label' => 'Sender Name',                  'type' => 'text'],
            ['key' => 'email_sender_address',  'value' => 'noreply@ktmb.com.my', 'group' => 'email', 'label' => 'Sender Email',           'type' => 'text'],
            ['key' => 'email_do_submitted',    'value' => 'Dear {{vendor_name}}, your Delivery Order {{do_number}} has been submitted successfully.', 'group' => 'email', 'label' => 'DO Submitted Template', 'type' => 'textarea'],
            ['key' => 'email_inv_submitted',   'value' => 'Dear {{vendor_name}}, your Invoice {{invoice_number}} (RM {{total}}) has been received and is under review.', 'group' => 'email', 'label' => 'Invoice Submitted Template', 'type' => 'textarea'],
            ['key' => 'email_inv_approved',    'value' => 'Dear {{vendor_name}}, your Invoice {{invoice_number}} has been approved. Payment will be processed per your payment terms.', 'group' => 'email', 'label' => 'Invoice Approved Template', 'type' => 'textarea'],

            // Integrations
            ['key' => 'smtp_host',             'value' => '',           'group' => 'integration', 'label' => 'SMTP Host',                 'type' => 'text'],
            ['key' => 'smtp_port',             'value' => '587',        'group' => 'integration', 'label' => 'SMTP Port',                 'type' => 'number'],
            ['key' => 'smtp_username',         'value' => '',           'group' => 'integration', 'label' => 'SMTP Username',             'type' => 'text'],
            ['key' => 'smtp_password',         'value' => '',           'group' => 'integration', 'label' => 'SMTP Password',             'type' => 'text'],
            ['key' => 'smtp_encryption',       'value' => 'tls',        'group' => 'integration', 'label' => 'Encryption',               'type' => 'select'],
            ['key' => 'oracle_host',           'value' => '',           'group' => 'integration', 'label' => 'Oracle DB Host',            'type' => 'text'],
            ['key' => 'oracle_port',           'value' => '1521',       'group' => 'integration', 'label' => 'Oracle DB Port',            'type' => 'number'],
            ['key' => 'oracle_service',        'value' => '',           'group' => 'integration', 'label' => 'Oracle Service Name',       'type' => 'text'],
            ['key' => 'oracle_username',       'value' => '',           'group' => 'integration', 'label' => 'Oracle Username',           'type' => 'text'],
        ];

        foreach ($defaults as $row) {
            DB::table('system_settings')->insert(array_merge($row, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        DB::statement("ALTER TABLE customers MODIFY COLUMN role ENUM('admin','manager','user','customer') NOT NULL DEFAULT 'customer'");
    }
};
