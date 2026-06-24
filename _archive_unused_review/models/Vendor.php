<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'suppliers';
    protected $primaryKey = 'supplier_id';
    public $timestamps = true;

    protected $fillable = [
        'supplier_name',
        'vendor_number',
        'billing_address',
        'status',
        'contact_person',
        'phone',
        'email',
        'inactive_date',
    ];

    protected $casts = [
        'inactive_date' => 'datetime',
    ];

    /**
     * Check if vendor is active
     */
    public function isActive()
    {
        return $this->status === 'active' && is_null($this->inactive_date);
    }

    /**
     * Relationship with DeliveryOrders
     */
    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'supplier_id', 'supplier_id');
    }

    /**
     * Relationship with Invoices
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'supplier_id', 'supplier_id');
    }

    /**
     * Relationship with AuditLogs
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'vendor_id', 'supplier_id');
    }

    /**
     * Relationship with User (if needed for auth)
     */
    public function users()
    {
        return $this->hasMany(User::class, 'vendor_id', 'supplier_id');
    }
}
