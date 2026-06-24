<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';
    protected $primaryKey = 'log_id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'action',
        'affected_record',
        'timestamp',
        'vendor_id',
        'do_id',
        'officer_id',
        'invoice_id',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    /**
     * Get the vendor associated with this audit log
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'supplier_id');
    }

    /**
     * Get the delivery order associated with this audit log
     */
    public function deliveryOrder()
    {
        return $this->belongsTo(DeliveryOrder::class, 'do_id', 'do_id');
    }

    /**
     * Get the officer (customer) who performed the action
     */
    public function officer()
    {
        return $this->belongsTo(Customer::class, 'officer_id', 'user_id');
    }

    /**
     * Get the invoice associated with this audit log
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'inventory_id');
    }

    /**
     * Get resource associated with this audit log (if applicable)
     */
    public function resource()
    {
        return $this->belongsTo(Resource::class, 'resource_id', 'resource_id');
    }

    /**
     * Create a new audit log entry
     */
    public static function createLog(
        string $action,
        string $affectedRecord,
        ?int $vendorId = null,
        ?int $doId = null,
        ?int $officerId = null,
        ?int $invoiceId = null
    ): self {
        return self::create([
            'action' => $action,
            'affected_record' => $affectedRecord,
            'timestamp' => now(),
            'vendor_id' => $vendorId,
            'do_id' => $doId,
            'officer_id' => $officerId,
            'invoice_id' => $invoiceId,
        ]);
    }

    /**
     * Scope: Get logs for a specific vendor
     */
    public function scopeForVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    /**
     * Scope: Get logs for a specific delivery order
     */
    public function scopeForDeliveryOrder($query, $doId)
    {
        return $query->where('do_id', $doId);
    }

    /**
     * Scope: Get logs for a specific invoice
     */
    public function scopeForInvoice($query, $invoiceId)
    {
        return $query->where('invoice_id', $invoiceId);
    }

    /**
     * Scope: Get logs by action type
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope: Get recent logs
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('timestamp', '>=', now()->subDays($days));
    }
}
