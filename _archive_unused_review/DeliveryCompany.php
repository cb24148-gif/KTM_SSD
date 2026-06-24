<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;

class DeliveryCompany extends Model
{
    protected $table = 'delivery_companies';

    protected $fillable = [
        'company_name',
        'contact_person',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'customer_company_id', 'id');
    }
}
