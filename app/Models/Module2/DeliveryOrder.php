<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryOrder extends Model
{
    use HasFactory;

    protected $table      = 'delivery_orders';
    protected $primaryKey = 'do_id';
    public    $timestamps = true;

    protected $fillable = [
        'do_number',
        'po_number',
        'staff_id',
        'do_link',
        'proof_link',
        'status',
        'reason',
        'created_by',
        'created_date',
        'user_id',
        'supplier_id',
    ];

    protected $casts = [
        'created_date' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // ── Status helpers ────────────────────────────────────────────────
    public function isSubmitted(): bool   { return $this->status === 'submitted'; }
    public function isUnderReview(): bool { return $this->status === 'under_review'; }
    public function isApproved(): bool    { return $this->status === 'approved'; }
    public function isRejected(): bool    { return $this->status === 'rejected'; }

    // ── Scopes ────────────────────────────────────────────────────────
    public function scopeSubmitted($query)   { return $query->where('status', 'submitted'); }
    public function scopeUnderReview($query) { return $query->where('status', 'under_review'); }
    public function scopeApproved($query)    { return $query->where('status', 'approved'); }
    public function scopeRejected($query)    { return $query->where('status', 'rejected'); }
    public function scopeBySupplier($query, $supplierId) { return $query->where('supplier_id', $supplierId); }

    // ── Relations ─────────────────────────────────────────────────────
    public function customer()
    {
        return $this->belongsTo(\App\Models\Module1\Customer::class, 'user_id', 'user_id');
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Models\Module1\Vendor::class, 'supplier_id', 'supplier_id');
    }

    public function invoice()
    {
        return $this->hasOne(\App\Models\Module3\Invoice::class, 'do_id', 'do_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(\App\Models\Shared\AuditLog::class, 'do_id', 'do_id');
    }
}
