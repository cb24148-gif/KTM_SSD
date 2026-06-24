<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;

class SupportingDocument extends Model
{
    protected $table      = 'supporting_documents';
    protected $primaryKey = 'id';
    public    $timestamps = true;

    protected $fillable = [
        'supplier_id',
        'user_id',
        'document_reference',
        'title',
        'file_path',
        'notes',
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
        return $this->hasMany(DeliveryOrder::class, 'supporting_document_id', 'id');
    }

    public function isSubmitted(): bool   { return $this->status === 'submitted'; }
    public function isUnderReview(): bool { return $this->status === 'under_review'; }
    public function isApproved(): bool    { return $this->status === 'approved'; }
    public function isRejected(): bool    { return $this->status === 'rejected'; }

    public static function generateReference(): string
    {
        $year  = now()->year;
        $count = static::whereYear('created_at', $year)
                        ->whereNotNull('document_reference')
                        ->count() + 1;
        return sprintf('REF-%d-%04d', $year, $count);
    }
}
