<?php

namespace App\Models\Module1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table      = 'customers';
    protected $primaryKey = 'user_id';
    public    $timestamps = true;

    protected $fillable = [
        'username',
        'role',
        'email',
        'password_hash',
        'status',
        'last_login',
        'profile_photo_path',
    ];

    protected $hidden = ['password_hash'];

    protected $casts = ['last_login' => 'datetime'];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function profilePhotoUrl(): ?string
    {
        if (!$this->profile_photo_path) {
            return null;
        }
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($this->profile_photo_path)) {
            return null;
        }
        return asset('storage/' . $this->profile_photo_path);
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function updateLastLogin(): void
    {
        $this->last_login = now();
        $this->save();
    }

    public function deliveryOrders()
    {
        return $this->hasMany(\App\Models\Module2\DeliveryOrder::class, 'user_id', 'user_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(\App\Models\Shared\AuditLog::class, 'user_id', 'user_id');
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\Shared\SupplierNotification::class, 'user_id', 'user_id')
                    ->orderByDesc('created_at');
    }

    public function unreadNotifications()
    {
        return $this->hasMany(\App\Models\Shared\SupplierNotification::class, 'user_id', 'user_id')
                    ->where('status', 'unread')
                    ->orderByDesc('created_at');
    }
}
