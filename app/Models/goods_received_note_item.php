<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class goods_received_note_item extends Model
{
    protected $fillable = [
        'id',
        'grnId',
        'itemId',
        'itemCategoryId',
        'sequenceNumber',
        'batchNumber',
        'receivedQuantity',
        'unitPrice',
        'totalAmount',
        'total'
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'grnId' => 'string',
        'itemId' => 'string',
        'itemCategoryId' => 'string',
        'sequenceNumber' => 'integer',
        'batchNumber' => 'integer',
        'receivedQuantity' => 'float',
        'unitPrice' => 'float',
        'totalAmount' => 'float',
        'total' => 'float'
    ];

    public static function isDuplicate($itemId, $grnId, $sequenceNumber){
        return self::where('itemId', $itemId)
            ->where('grnId', $grnId)
            ->where('sequenceNumber', $sequenceNumber)
            ->exists();
    }


    public function purchaseOrder(){
        return $this->belongsTo(goods_received_note::class, 'grnId', 'grnId');
    }


}
