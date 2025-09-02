<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier_payment extends Model
{
    protected $fillable = [
        'supplierPaymentId ',
        'supplierId ',
        'paymentDate',
        'paymentAmount',
        'paymentMethod',
        'status',
    ];

    protected $primaryKey = 'supplierPaymentId';

    protected $casts = [
        'supplierPaymentId' => 'string',
    ];
}
