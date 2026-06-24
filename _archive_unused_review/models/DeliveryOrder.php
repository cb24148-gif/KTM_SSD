<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryOrder extends Model
{
    use HasFactory;

    protected $table = 'delivery_orders';
    protected $primaryKey = 'do_id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'do_number',
        'po_number',
        'staff_id',
        'do_date',
        'proof_link',
        'status',
        'reason',
        'created_by',
        'created_date',
        'user_id',
        'supplier_id',
    ];

    protected $casts = [
        'do_date' => 'datetime',
        'created_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the customer/user who created this delivery order
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'user_id', 'user_id');
    }

    /**
     * Get the supplier for this delivery order
     */
    public function supplier()
    {
        return $this->belongsTo(Vendor::class, 'supplier_id', 'supplier_id');
    }

    /**
     * Get audit logs for this delivery order
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'do_id', 'do_id');
    }

    /**
     * Check if delivery order is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if delivery order is shipped
     */
    public function isShipped(): bool
    {
        return $this->status === 'shipped';
    }

    /**
     * Check if delivery order is delivered
     */
    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    /**
     * Check if delivery order is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Scope: Get pending delivery orders
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Get delivered delivery orders
     */
    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    /**
     * Scope: Get delivery orders by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Get delivery orders by supplier
     */
    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }
}
