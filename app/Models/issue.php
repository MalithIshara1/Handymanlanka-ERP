<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class issue extends Model
{
    protected $table = 'issues';

    protected $fillable = [
        'issueId',
        'projectId',
        'employeeId',
        'issuedBy',
        'issueDate',
        'status',
    ];

    protected $primaryKey = 'issueId';

    protected $casts = [
        'issueId' => 'string',
        'projectId' => 'string',
        'employeeId' => 'string',
        'issuedBy' => 'string',
        'issueDate' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(issue_item::class, 'issueId', 'issueId');
    }
}
