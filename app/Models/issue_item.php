<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class issue_item extends Model
{
    protected $fillable = [
        'id',
        'issueId',
        'itemId',
        'itemCategoryId',
        'sequenceNumber',
        'quantity',
    ];

    protected $primaryKey = 'id';

    protected $casts = [
        'issueId' => 'string',
        'itemId' => 'string',
        'itemCategoryId' => 'string',
        'sequenceNumber' => 'integer',
        'quantity' => 'float',
    ];

    public static function isDuplicate($itemId, $issueId, $sequenceNumber){
        return self::where('itemId', $itemId)
            ->where('issueId', $issueId)
            ->where('sequenceNumber', $sequenceNumber)
            ->exists();
    }

    public function issue(){
        return $this->belongsTo(issue::class, 'issueId', 'issueId');
    }
}
