<?php

namespace App\Models\Module1;

use Illuminate\Database\Eloquent\Model;

class VendorRegistryLog extends Model
{
    protected $table = 'vendor_registry_logs';
    public $timestamps = false;

    protected $fillable = [
        'action',
        'vendor_email',
        'supplier_id',
        'user_id',
        'result',
        'details',
        'ip_address',
        'logged_at',
    ];

    protected $casts = [
        'logged_at' => 'datetime',
        'details'   => 'array',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'supplier_id', 'supplier_id');
    }
}
