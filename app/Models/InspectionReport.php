<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionReport extends Model
{
    protected $fillable = [
        'report_id',
        'soilCondition',
        'weatherAndPest',
        'request_id',
        'engineer_id',
        'findings',
        'recommendations',
        'status',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'report_id');
    }
}
