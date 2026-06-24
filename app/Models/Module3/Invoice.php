<?php

namespace App\Models\Module3;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $table      = 'invoices';
    protected $primaryKey = 'invoice_id';
    protected $keyType    = 'int';
    public    $incrementing = true;
    public    $timestamps   = true;

    protected $fillable = [
        'invoice_number',
        'issue_date',
        'do_id',
        'subtotal',
        'tax',
        'discount',
        'credit_note',
        'total',
        'description',
        'status',
        'staff_id',
        'created_id',
        'reason',
        'supplier_id',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'subtotal'    => 'decimal:2',
        'tax'         => 'decimal:2',
        'discount'    => 'decimal:2',
        'total'       => 'decimal:2',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    // ── Description accessor — transparently returns text from JSON envelope ──
    public function getDescriptionAttribute($value): string
    {
        if (!$value) return '';
        $decoded = json_decode($value, true);
        if (is_array($decoded) && array_key_exists('text', $decoded)) {
            return $decoded['text'] ?? '';
        }
        return $value; // Legacy: plain text (no JSON envelope)
    }

    // ── Returns saved unit prices stored inside the description column ──
    public function getUnitPrices(): array
    {
        $raw = $this->getRawOriginal('description');
        if (!$raw) return [];
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && isset($decoded['unit_prices'])) {
            return array_map('floatval', $decoded['unit_prices']);
        }
        return [];
    }

    // ── Status helpers ────────────────────────────────────────────────
    public function isSubmitted(): bool  { return $this->status === 'submitted'; }
    public function isCompleted(): bool  { return in_array($this->status, ['paid']); }
    public function isCancelled(): bool  { return in_array($this->status, ['cancelled', 'rejected']); }

    // ── Scopes ────────────────────────────────────────────────────────
    public function scopeSubmitted($query)               { return $query->where('status', 'submitted'); }
    public function scopeBySupplier($query, $supplierId) { return $query->where('supplier_id', $supplierId); }

    // ── Relations ─────────────────────────────────────────────────────
    public function deliveryOrder()
    {
        return $this->belongsTo(\App\Models\Module2\DeliveryOrder::class, 'do_id', 'do_id');
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Models\Module1\Vendor::class, 'supplier_id', 'supplier_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(\App\Models\Shared\AuditLog::class, 'invoice_id', 'invoice_id');
    }
}
