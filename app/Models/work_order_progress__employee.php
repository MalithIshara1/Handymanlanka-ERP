<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class work_order_progress__employee extends Model
{
    protected $table = 'work_order_progress_employee';

    protected $fillable = [
        'id',
        'WorkOrderProgressId',
        'workOrderId',
        'sequenceNumber',
        'employeeId',
        'startTime',
        'endTime',
        'workedHours',
        'payment',
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'workOrderId' => 'string',
        'employeeId' => 'string',
    ];

    public function workOrderprogress()
    {
        return $this->belongsTo(work_order_progress::class, 'workOrderId', 'workOrderId');
    }

}
