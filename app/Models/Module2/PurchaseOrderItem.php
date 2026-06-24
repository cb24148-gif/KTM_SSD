<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $table = 'purchase_order_items';

    protected $fillable = ['po_id', 'item_no', 'description', 'quantity'];

    protected $casts = ['quantity' => 'integer'];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id', 'po_id');
    }
}