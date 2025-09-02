<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class item_category extends Model
{
    protected $fillable = [
        'itemCategoryId',
        'categoryName',
        
    ];

    protected $primaryKey = 'itemCategoryId';

    protected $casts = [
        'itemCategoryId' => 'string',  // Ensure itemCategoryId is cast as string
    ];

    public function items()
    {
        return $this->hasMany(item::class, 'itemCategoryId', 'itemCategoryId');
    }
}
