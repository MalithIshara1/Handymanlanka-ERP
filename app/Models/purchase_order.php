<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchase_order extends Model
{
    protected $fillable = [
        'purchaseOrderId',
        'purchaseOrderDate',
        'expectedDelivery',
        'grandTotal',
        'status',
        'purchaseRequestId',
        'supplierId'
    ];

    protected $primaryKey = 'purchaseOrderId';

    protected $casts = [
        'purchaseOrderId' => 'string',
    ];

    public function items()
    {
        return $this->hasMany(purchase_order_item::class, 'purchaseOrderId', 'purchaseOrderId');
    }
}
