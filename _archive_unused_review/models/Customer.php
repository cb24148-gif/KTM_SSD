<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'customers';
    protected $primaryKey = 'user_id';
    public $timestamps = true;

    protected $fillable = [
        'username',
        'role',
        'email',
        'password_hash',
        'status',
        'last_login',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected $casts = [
        'last_login' => 'datetime',
    ];

    /**
     * Get password attribute for authentication
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Check if user is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if user has role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Update last login
     */
    public function updateLastLogin()
    {
        $this->last_login = now();
        $this->save();
    }

    /**
     * Relationship with DeliveryOrders
     */
    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'user_id', 'user_id');
    }

    /**
     * Relationship with Invoices
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'user_id', 'user_id');
    }

    /**
     * Relationship with AuditLogs
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'officer_id', 'user_id');
    }
}
