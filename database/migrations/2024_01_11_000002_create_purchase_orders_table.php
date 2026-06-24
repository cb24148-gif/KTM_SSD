<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id('po_id');
            $table->string('po_number', 50)->unique();
            $table->string('ktm_project_ref', 200)->nullable();
            $table->text('description')->nullable();
            $table->string('vendor_number', 25)->nullable()
                  ->comment('Links to ktm_suppliers.suppliers.vendor_number');
            $table->decimal('amount', 15, 2)->default(0);
            $table->enum('status', ['active', 'closed', 'cancelled'])->default('active');
            $table->date('issued_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });

        // Seed simulated PO records
        DB::table('purchase_orders')->insert([
            ['po_number' => 'PO-2026-00001', 'ktm_project_ref' => 'KTM-PROJ-LRT3-001', 'description' => 'Supply of signalling equipment',        'vendor_number' => 'KTM-V-001', 'amount' => 125000.00, 'status' => 'active', 'issued_date' => '2026-01-15', 'expiry_date' => '2026-12-31', 'created_at' => now(), 'updated_at' => now()],
            ['po_number' => 'PO-2026-00002', 'ktm_project_ref' => 'KTM-PROJ-ETS-002',  'description' => 'Maintenance spare parts for ETS fleet',   'vendor_number' => 'KTM-V-001', 'amount' => 87500.00,  'status' => 'active', 'issued_date' => '2026-02-01', 'expiry_date' => '2026-12-31', 'created_at' => now(), 'updated_at' => now()],
            ['po_number' => 'PO-2026-00003', 'ktm_project_ref' => 'KTM-PROJ-KL-003',   'description' => 'Station renovation materials — KL Sentral','vendor_number' => 'KTM-V-001', 'amount' => 210000.00, 'status' => 'active', 'issued_date' => '2026-03-10', 'expiry_date' => '2026-12-31', 'created_at' => now(), 'updated_at' => now()],
            ['po_number' => 'PO-2025-09901', 'ktm_project_ref' => 'KTM-PROJ-OLD-099',  'description' => 'Closed 2025 project — electrical works',   'vendor_number' => 'KTM-V-001', 'amount' => 45000.00,  'status' => 'closed', 'issued_date' => '2025-06-01', 'expiry_date' => '2025-12-31', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
