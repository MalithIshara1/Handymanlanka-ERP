<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class work_order_progress_items extends Model
{
    protected $table = 'work_order_progress_items';

    protected $fillable = [
        'id',
        'WorkOrderProgressId',
        'workOrderId',
        'itemCategoryId',
        'itemId',
        'sequnceNumber',
        'quantity',
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'workOrderId' => 'string',
        'itemCategoryId' => 'string',
        'itemId' => 'string',
    ];

    public function workOrderprogress()
    {
        return $this->belongsTo(work_order_progress::class, 'workOrderId', 'workOrderId');
    }

}
