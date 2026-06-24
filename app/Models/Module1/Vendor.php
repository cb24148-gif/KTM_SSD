<?php

namespace App\Models\Module1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    // Uses main ktm_edois database (no longer reads from supplier_db)
    protected $table      = 'suppliers';
    protected $primaryKey = 'supplier_id';
    public    $timestamps = true;

    protected $fillable = [
        'supplier_name',
        'vendor_number',
        'billing_address',
        'contact_person',
        'phone',
        'email',
        'status',
        'inactive_date',
    ];

    protected $casts = [
        'inactive_date' => 'datetime',
    ];

    public function getCompanyNameAttribute(): string
    {
        return $this->supplier_name ?? '';
    }

    public function isActive(): bool
    {
        $statusOk   = strtolower(trim($this->status ?? '')) === 'active';
        $notExpired = is_null($this->inactive_date) || $this->inactive_date->isFuture();
        return $statusOk && $notExpired;
    }

    public function isVerified(): bool
    {
        if (array_key_exists('is_verified', $this->attributes)) {
            return in_array($this->attributes['is_verified'], [1, '1', true, 'true', 'yes', 'verified'], true);
        }

        if (array_key_exists('status', $this->attributes)) {
            return in_array(strtolower((string) $this->attributes['status']), ['active', 'approved', 'verified'], true);
        }

        return false;
    }

    public function deliveryOrders()
    {
        return $this->hasMany(\App\Models\Module2\DeliveryOrder::class, 'supplier_id', 'supplier_id');
    }

    public function invoices()
    {
        return $this->hasMany(\App\Models\Module3\Invoice::class, 'supplier_id', 'supplier_id');
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\Shared\SupplierNotification::class, 'supplier_id', 'supplier_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(\App\Models\Shared\AuditLog::class, 'supplier_id', 'supplier_id');
    }

    public function scopeActive($query)
    {
        return $query->whereRaw("LOWER(TRIM(status)) = 'active'")
                     ->where(function ($q) {
                         $q->whereNull('inactive_date')
                           ->orWhere('inactive_date', '>', now());
                     });
    }

    public function scopeInactive($query)
    {
        return $query->where(function ($q) {
            $q->whereRaw("LOWER(TRIM(status)) != 'active'")
              ->orWhere('inactive_date', '<=', now());
        });
    }
}
