<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/*
 * ERD Phase 3 — Create local suppliers table in ktm_edois.
 *
 * The ERD defines Supplier as a first-class entity in the main database.
 * Previously, supplier data lived exclusively in ktm_suppliers (cross-DB, read-only).
 * This migration creates a local mirror table and seeds it from ktm_suppliers.suppliers.
 *
 * The ktm_suppliers database connection continues to exist for data sync.
 * The local suppliers table becomes the canonical read table for the Laravel app.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('supplier_id_ext')->nullable();
                $table->string('supplier_name', 200);
                $table->string('vendor_number', 25)->unique();
                $table->text('billing_address')->nullable();
                $table->string('contact_person', 100)->nullable();
                $table->string('phone', 200)->nullable();
                $table->string('email', 200);
                $table->string('status', 20)->default('active');
                $table->datetime('inactive_date')->nullable();
                $table->string('company_reg_no', 200)->nullable();
                $table->tinyInteger('is_verified')->default(1);
                $table->timestamps();
            });
        }

        // Seed from ktm_suppliers.suppliers
        try {
            $rows = DB::connection('supplier_db')
                ->table('suppliers')
                ->get();

            foreach ($rows as $row) {
                DB::table('suppliers')->insertOrIgnore([
                    'supplier_id_ext' => $row->supplier_id ?? null,
                    'supplier_name'   => $row->supplier_name,
                    'vendor_number'   => $row->vendor_number,
                    'billing_address' => $row->billing_address ?? null,
                    'contact_person'  => $row->contact_person ?? null,
                    'phone'           => $row->phone ?? null,
                    'email'           => $row->email,
                    'status'          => $row->status ?? 'active',
                    'inactive_date'   => $row->inactive_date ?? null,
                    'company_reg_no'  => $row->company_reg_no ?? null,
                    'is_verified'     => $row->is_verified ?? 1,
                    'created_at'      => $row->created_at ?? now(),
                    'updated_at'      => $row->updated_at ?? now(),
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('suppliers seed from ktm_suppliers failed: ' . $e->getMessage());
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
