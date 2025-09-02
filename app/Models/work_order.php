<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class work_order extends Model
{
    protected $table = 'work_orders';

    protected $fillable = [
        'workOrderId',
        'projectId',
        'assignedTo',
        'description',
        'startDate',
        'endDate',
        'status',
    ];

    protected $primaryKey = 'workOrderId';

    protected $casts = [
        'workOrderId' => 'string',
        'projectId' => 'string',
        'assignedTo' => 'string',
    ];

    public function items()
    {
        return $this->hasMany(work_order_item::class, 'workOrderId', 'workOrderId');
    }

    public function progress() {
        return $this->hasMany(work_order_progress::class, 'workOrderId', 'workOrderId');
    }
}
