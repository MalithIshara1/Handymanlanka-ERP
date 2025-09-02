<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class work_order_item extends Model
{
    protected $fillable = [
        'id',
        'workOrderId',
        'itemId',
        'itemCategoryId',
        'sequenceNumber',
        'quantity',
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'workOrderId' => 'string',
        'itemId' => 'string',
        'itemCategoryId' => 'string',
        'sequenceNumber' => 'integer',
        'quantity' => 'float',
    ];

    public static function isDuplicate($itemId, $workOrderId, $sequenceNumber){
        return self::where('itemId', $itemId)
            ->where('workOrderId', $workOrderId)
            ->where('sequenceNumber', $sequenceNumber)
            ->exists();
    }

    public function workOrder(){
        return $this->belongsTo(work_order::class, 'workOrderId', 'workOrderId');
    }
}
