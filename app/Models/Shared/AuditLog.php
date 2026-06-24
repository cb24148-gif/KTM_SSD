<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuditLog extends Model
{
    use HasFactory;

    protected $table      = 'audit_logs';
    protected $primaryKey = 'audit_log_id';
    protected $keyType    = 'int';
    public    $incrementing = true;
    public    $timestamps   = false;

    protected $fillable = [
        'action',
        'affected_record',
        'timestamp',
        'supplier_id',
        'do_id',
        'user_id',
        'invoice_id',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    // ── Relations ─────────────────────────────────────────────────────
    public function supplier()
    {
        return $this->belongsTo(\App\Models\Module1\Vendor::class, 'supplier_id', 'supplier_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\Module1\Customer::class, 'user_id', 'user_id');
    }

    public function deliveryOrder()
    {
        return $this->belongsTo(\App\Models\Module2\DeliveryOrder::class, 'do_id', 'do_id');
    }

    public function invoice()
    {
        return $this->belongsTo(\App\Models\Module3\Invoice::class, 'invoice_id', 'invoice_id');
    }

    // ── Static factory ────────────────────────────────────────────────
    public static function createLog(
        string $action,
        string $affectedRecord,
        ?int $vendorId   = null,
        ?int $doId       = null,
        ?int $officerId  = null,  // kept for call-site compatibility; stored as user_id
        ?int $invoiceId  = null
    ): self {
        return self::create([
            'action'          => $action,
            'affected_record' => $affectedRecord,
            'timestamp'       => now(),
            'supplier_id'     => $vendorId,
            'do_id'           => $doId,
            'user_id'         => $officerId,
            'invoice_id'      => $invoiceId,
        ]);
    }

    // ── Scopes ────────────────────────────────────────────────────────
    public function scopeForVendor($query, $vendorId)   { return $query->where('supplier_id', $vendorId); }
    public function scopeForDeliveryOrder($query, $doId) { return $query->where('do_id', $doId); }
    public function scopeForInvoice($query, $invoiceId)  { return $query->where('invoice_id', $invoiceId); }
    public function scopeByAction($query, $action)       { return $query->where('action', $action); }
    public function scopeRecent($query, $days = 7)       { return $query->where('timestamp', '>=', now()->subDays($days)); }
}
