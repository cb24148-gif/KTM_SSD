<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderItem extends Model
{
    protected $table = 'delivery_order_items';

    protected $fillable = ['delivery_order_id', 'item_no', 'description', 'quantity'];

    protected $casts = ['quantity' => 'integer'];

    public function deliveryOrder()
    {
        return $this->belongsTo(DeliveryOrder::class, 'delivery_order_id', 'do_id');
    }
}