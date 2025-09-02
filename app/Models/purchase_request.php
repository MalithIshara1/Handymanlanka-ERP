<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchase_request extends Model
{

    protected $table = 'purchase_requests'; // Update if needed

    protected $fillable = [
        'purchaseRequestId',
        'purchaseRequestDate',
        'expectedDelivery',
        'grandTotal',
        'status',
        'supplierId',
    ];

    protected $primaryKey = 'purchaseRequestId';

    protected $casts = [
        'purchaseRequestId' => 'string',
        'supplierId' => 'string',
    ];

    public function items(){
        return $this->hasMany(purchase_request_item::class, 'purchaseRequestId', 'purchaseRequestId')
                ->with(['item', 'category']);  // Eager load the related 'item' and 'category' models
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class, 'supplierId', 'supplierId');
    }
}
