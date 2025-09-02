<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class expenses_category extends Model
{
    protected $fillable = [
        'expensesCategoryId',
        'categoryName',
        
    ];

    protected $primaryKey = 'expensesCategoryId';

    protected $casts = [
        'expensesCategoryId' => 'string',  // Ensure expensesCategoryId is cast as string
    ];
}
