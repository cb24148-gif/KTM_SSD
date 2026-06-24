<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;

class PoSubmission extends Model
{
    protected $table = 'po_submissions';

    protected $fillable = [
        'supplier_id',
        'user_id',
        'file_path',
        'notes',
        'po_number',
        'status',
        'reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(\App\Models\Module1\Vendor::class, 'supplier_id', 'supplier_id');
    }

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'po_submission_id', 'id');
    }

    public static function generatePoNumber(): string
    {
        $year  = now()->year;
        $count = static::whereYear('created_at', $year)->whereNotNull('po_number')->count() + 1;
        return sprintf('PO-%d-%04d', $year, $count);
    }
}
