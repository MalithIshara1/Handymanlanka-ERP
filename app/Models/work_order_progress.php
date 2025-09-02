<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class work_order_progress extends Model
{
    protected $table = 'work_order_progress';

    protected $fillable = [
        'id',
        'WorkOrderProgressId',
        'workOrderId',
        'updatedBy',
        'date',
        'description',
        'status',
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'workOrderId' => 'string',
        'updatedBy' => 'string',
        'date' => 'date',
    ];

    public function workOrder()
    {
        return $this->belongsTo(work_order::class, 'workOrderId', 'workOrderId');
    }

    public function workOrderprogressitems()
    {
        return $this->hasMany(work_order_progress_items::class, 'workOrderId', 'workOrderId');
    }

    public function workOrderprogressemployees()
    {
        return $this->hasMany(work_order_progress__employee::class, 'workOrderId', 'workOrderId');
    }
}
