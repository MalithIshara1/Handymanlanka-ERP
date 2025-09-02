<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class item_batches extends Model
{
    protected $fillable = [
        'id',
        'itemId',
        'batchNumber',
        'price',
        'quantity',
        'receivedDate'
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'id' => 'string',
        'itemId' => 'string',
        'batchNumber' => 'integer',
        'price' => 'double',
        'quantity' => 'double',

    ];

    public function items(){
        return $this->belongsTo(item::class, 'itemId', 'itemId');
    }
}
