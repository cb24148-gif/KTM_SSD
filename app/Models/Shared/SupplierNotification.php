<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Model;

class SupplierNotification extends Model
{
    protected $table      = 'notifications';
    protected $primaryKey = 'notification_id';
    public    $timestamps = false;

    protected $fillable = [
        'user_id',
        'supplier_id',
        'type',
        'status',
        'content',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function markRead(): void
    {
        $this->update(['status' => 'read']);
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Models\Module1\Vendor::class, 'supplier_id', 'supplier_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\Module1\Customer::class, 'user_id', 'user_id');
    }

    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
