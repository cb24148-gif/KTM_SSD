<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';
    protected $primaryKey = 'inventory_id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'invoice_number',
        'intro_date',
        'total',
        'tax',
        'status',
        'description',
        'discount',
        'staff_id',
        'subtotal',
        'credit_zone',
        'reason',
        'po_id',
        'created_id',
        'supplier_id',
    ];

    protected $casts = [
        'intro_date' => 'datetime',
        'total' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the customer/user who created this invoice
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'user_id', 'user_id');
    }

    /**
     * Get the supplier for this invoice
     */
    public function supplier()
    {
        return $this->belongsTo(Vendor::class, 'supplier_id', 'supplier_id');
    }

    /**
     * Get audit logs for this invoice
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'invoice_id', 'inventory_id');
    }

    /**
     * Check if invoice is in draft status
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if invoice is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if invoice is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if invoice is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Calculate net amount (subtotal - discount + tax)
     */
    public function getNetAmount(): float
    {
        return ($this->subtotal - $this->discount) + $this->tax;
    }

    /**
     * Scope: Get draft invoices
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope: Get approved invoices
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Get invoices by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Get invoices by supplier
     */
    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }
}
