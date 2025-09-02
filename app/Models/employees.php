<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employees extends Model
{
    protected $fillable = [
        'employeeId',
        'employeeName',
        'employeeGender',
        'employeeDateOfBirth',
        'employeeEmail',
        'employeeContact',
        'employeePosition',
        'employeeAddressStreet',
        'employeeAddressCity',
        'employeeAddressPostalCode',
        'employeeStatus'
    ];

    protected $primaryKey = 'employeeId';

    protected $casts = [
        'employeeId' => 'string',  // Ensure employeeId is cast as string
    ];
}
