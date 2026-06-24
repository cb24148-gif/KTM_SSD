<?php

namespace App\Models\Module3;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $table = 'invoice_items';

    protected $fillable = [
        'invoice_id',
        'delivery_order_item_id',
        'item_no',
        'description',
        'uom',
        'quantity',
        'unit_price',
        'amount',
    ];

    protected $casts = [
        'quantity'   => 'integer',
        'unit_price' => 'decimal:2',
        'amount'     => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'inventory_id');
    }

    public function deliveryOrderItem()
    {
        return $this->belongsTo(\App\Models\Module2\DeliveryOrderItem::class, 'delivery_order_item_id', 'id');
    }
}
