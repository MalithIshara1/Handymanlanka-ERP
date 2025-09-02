<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class item extends Model
{
    protected $fillable = [
        'itemId',
        'itemCategoryId',
        'itemName',
        'supplierId',
        'price',
        'fixed',
        'quantity',
        'stockUnit',
        'status',
    ];

    protected $primaryKey = 'itemId';

    protected $casts = [
        'itemId' => 'string',  // Ensure itemId is cast as string
    ];

    public function itemCategory()
    {
        return $this->belongsTo(item_category::class, 'itemCategoryId', 'itemCategoryId');
    }

    public function itemBatches()
    {
        return $this->hasMany(item_batches::class, 'itemId', 'itemId');
    }
}
