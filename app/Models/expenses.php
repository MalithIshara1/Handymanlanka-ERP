<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class expenses extends Model
{
    protected $fillable = [
        'expensesId',
        'projectId',
        'expensesCategoryId',
        'description',
        'date',
        'voucherNo',
        'amount',
    ];

    protected $primaryKey = 'expensesId';

    protected $casts = [
        'expensesId' => 'string',  // Ensure expensesId is cast as string
    ];
}
