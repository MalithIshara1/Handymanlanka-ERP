<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_income extends Model
{
    protected $fillable = [
        'projectIncomeId',
        'projectId',
        'date',
        'amount',
        'description',
    ];

    protected $primaryKey = 'projectIncomeId';

    protected $casts = [
        'projectIncomeId' => 'string',
    ];

}
