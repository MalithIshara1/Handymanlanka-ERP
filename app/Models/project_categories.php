<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_categories extends Model
{
    protected $fillable = [
        'projectCategoryId',
        'projectCategoryName',
    ];

    protected $primaryKey = 'projectCategoryId';

    protected $casts = [
        'projectCategoryId' => 'string',  // Ensure projectCategoryId is cast as string
    ];
}
