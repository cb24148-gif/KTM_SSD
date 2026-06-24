<?php

namespace App\Models\Module1;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';

    protected $fillable = [
        'supplier_id_ext',
        'supplier_name',
        'vendor_number',
        'billing_address',
        'contact_person',
        'phone',
        'email',
        'status',
        'inactive_date',
        'company_reg_no',
        'is_verified',
    ];

    protected $casts = [
        'inactive_date' => 'datetime',
        'is_verified'   => 'boolean',
    ];

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
