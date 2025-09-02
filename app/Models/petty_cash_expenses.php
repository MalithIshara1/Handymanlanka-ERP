<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class petty_cash_expenses extends Model
{
    protected $fillable = [
        'pettyCashId',
        'projectId',
        'date',
        'amount',
        'description',
    ];

    protected $primaryKey = 'pettyCashId';

    protected $casts = [
        'pettyCashId' => 'string',  // Ensure pettyCashId is cast as string
    ];

}
