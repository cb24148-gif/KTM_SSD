<?php

namespace App\Models\Module2;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';
    protected $primaryKey = 'po_id';

    protected $fillable = [
        'po_number', 'ktm_project_ref', 'description',
        'vendor_number', 'supplier_id', 'amount', 'status',
        'issued_date', 'expiry_date',
        'document_path', 'notes', 'created_by',
        'item_no', 'item_description', 'item_quantity',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'expiry_date' => 'date',
        'amount'      => 'decimal:2',
    ];

    // Decode items from JSON stored in item_description.
    // Falls back gracefully for legacy flat-string values.
    public function getItemsArray(): array
    {
        if ($this->item_description) {
            $decoded = json_decode($this->item_description, true);
            if (is_array($decoded) && !empty($decoded) && isset($decoded[0]['description'])) {
                return $decoded;
            }
        }
        // Legacy: item_description is a plain string, not JSON
        return [[
            'item_no'     => $this->item_no ?? '1001',
            'description' => $this->item_description ?? '',
            'quantity'    => (int) ($this->item_quantity ?? 1),
        ]];
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeForVendor($query, string $vendorNumber)
    {
        return $query->where('vendor_number', $vendorNumber);
    }

    public function scopeForSupplier($query, int $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'po_number', 'po_number');
    }
}