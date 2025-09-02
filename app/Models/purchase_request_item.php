<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchase_request_item extends Model
{
    protected $fillable = [
        'id',
        'purchaseRequestId',
        'itemId',
        'itemCategoryId',
        'sequenceNumber',
        'quantity',
        'unitPrice',
        'totalAmount'
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'purchaseRequestId' => 'string',
        'itemId' => 'string',
        'itemCategoryId' => 'string',
        'sequenceNumber' => 'integer',
        'quantity' => 'float',
        'unitPrice' => 'float',
        'totalAmount' => 'float'
    ];

    public static function isDuplicate($itemId, $purchaseRequestId, $sequenceNumber){
    return self::where('itemId', $itemId)
        ->where('purchaseRequestId', $purchaseRequestId)
        ->where('sequenceNumber', $sequenceNumber)
        ->exists();
    }

    public function purchaseRequest(){
        return $this->belongsTo(purchase_request::class, 'purchaseRequestId', 'purchaseRequestId');
    }

    // Relationship with item
    public function item()
    {
        return $this->belongsTo(Item::class, 'itemId', 'itemId');  // Assuming itemId is the foreign key
    }

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(item_category::class, 'itemCategoryId', 'itemCategoryId');  // Assuming itemCategoryId is the foreign key
    }

}
