<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_details extends Model
{
    protected $fillable = [
        'projectId',
        'projectName',
        'clientName',
        'clientContact',
        'description',
        'clientAddressStreet',
        'clientAddressCity',
        'clientAddressPostalCode',
    ];

    protected $primaryKey = 'projectId';

    protected $casts = [
        'projectId' => 'string',  // Ensure projectId is cast as string
    ];
}
