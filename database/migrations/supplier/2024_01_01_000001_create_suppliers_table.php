<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Combined supplier table for ktm_suppliers database.
 *
 * Merges:
 *   - KTM eDOIS spec (Supplier_id, Supplier_name, Billing_address, Vendor_number,
 *                      Contact_person, phone, email, status, Inactive_date)
 *   - Oracle Vendor Master (SUPPLIERID, SUPPLIER_COMP_REG_NO, SUPPLIER_COMP_NAME,
 *                           SUPPLIER_CTC_NO, SUPPLIER_CTC_PERSON, SUPPLIER_EMAIL_ADD,
 *                           SUPPLIER_EXPIRED_DATE, SUPPLIER_CTC_STATUS)
 */
return new class extends Migration
{
    protected $connection = 'supplier_db';

    public function up(): void
    {
        Schema::connection('supplier_db')->create('suppliers', function (Blueprint $table) {
            // Primary key
            $table->id('supplier_id');

            // Oracle: SUPPLIERID — registered vendor number (unique business identifier)
            $table->string('vendor_number', 25)->unique()
                  ->comment('Oracle SUPPLIERID — registered vendor number');

            // Oracle: SUPPLIER_COMP_REG_NO — company registration number (NEW, was missing)
            $table->string('company_reg_no', 200)->nullable()
                  ->comment('Oracle SUPPLIER_COMP_REG_NO — company registration number');

            // Spec: Supplier_name / Oracle: SUPPLIER_COMP_NAME
            $table->string('supplier_name', 200)
                  ->comment('Oracle SUPPLIER_COMP_NAME — registered company name');

            // Spec only: Billing_address — address for invoicing (not in Oracle export)
            $table->text('billing_address')->nullable()
                  ->comment('Address for invoicing — from eDOIS spec');

            // Spec: Contact_person / Oracle: SUPPLIER_CTC_PERSON
            $table->string('contact_person', 100)->nullable()
                  ->comment('Oracle SUPPLIER_CTC_PERSON — name of PIC');

            // Spec: phone / Oracle: SUPPLIER_CTC_NO
            $table->string('phone', 200)->nullable()
                  ->comment('Oracle SUPPLIER_CTC_NO — office/HP number');

            // Spec: email / Oracle: SUPPLIER_EMAIL_ADD
            $table->string('email', 200)->unique()
                  ->comment('Oracle SUPPLIER_EMAIL_ADD — vendor email (used for login)');

            // Spec: status / Oracle: SUPPLIER_CTC_STATUS
            $table->string('status', 20)->default('active')
                  ->comment('Oracle SUPPLIER_CTC_STATUS — active or inactive');

            // Spec: Inactive_date / Oracle: SUPPLIER_EXPIRED_DATE
            $table->dateTime('inactive_date')->nullable()
                  ->comment('Oracle SUPPLIER_EXPIRED_DATE — when vendor became inactive / expired');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('supplier_db')->dropIfExists('suppliers');
    }
};
