<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchase_order_item extends Model
{
    protected $fillable = [
        'id',
        'purchaseOrderId',
        'itemId',
        'itemCategoryId',
        'sequenceNumber',
        'quantity',
        'unitPrice',
        'totalAmount'
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'purchaseOrderId' => 'string',
        'itemId' => 'string',
        'itemCategoryId' => 'string',
        'sequenceNumber' => 'integer',
        'quantity' => 'float',
        'unitPrice' => 'float',
        'totalAmount' => 'float'
    ];

    public static function isDuplicate($itemId, $purchaseOrderId, $sequenceNumber){
        return self::where('itemId', $itemId)
            ->where('purchaseOrderId', $purchaseOrderId)
            ->where('sequenceNumber', $sequenceNumber)
            ->exists();
    }

    public function purchaseOrder(){
        return $this->belongsTo(purchase_order::class, 'purchaseOrderId', 'purchaseOrderId');
    }

}
