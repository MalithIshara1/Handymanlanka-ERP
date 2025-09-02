<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class goods_received_note extends Model
{
    protected $fillable = [
        'grnId',
        'purchaseOrderId',
        'supplierId',
        'grnDate',
        'discount',
        'vat',
        'grandTotal'
    ];

    protected $primaryKey = 'grnId';

    protected $casts = [
        'grnId' => 'string',
        'purchaseOrderId' => 'string',
        'supplierId' => 'string'
    ];

    public function items()
    {
        return $this->hasMany(goods_received_note_item::class, 'grnId', 'grnId');
    }
}
