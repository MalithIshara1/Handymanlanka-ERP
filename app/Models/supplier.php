<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    protected $fillable = [
        'supplierId',
        'supplierName',
        'contactPerson',
        'email',
        'phoneOne',
        'phoneTwo',
        'street',
        'city',
        'postalCode'
    ];

    protected $primaryKey = 'supplierId';

    protected $casts = [
        'supplierId' => 'string',  // Ensure supplierId is cast as string
    ];

    public function supplier(){
        return $this->hasMany(purchase_request::class, 'supplierId', 'supplierId');
    }
}
