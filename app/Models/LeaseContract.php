<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LeaseContract extends Model
{
    protected $fillable = [
        'issueDate',
        'startDate',
        'endDate',
        'status',
    ];

    protected $casts = [
        'issueDate' => 'datetime',
        'startDate' => 'datetime',
        'endDate' => 'datetime',
    ];

    public function plotLease(): HasOne
    {
        return $this->hasOne(PlotLease::class, 'contract_id');
    }

    public function toolLease(): HasOne
    {
        return $this->hasOne(ToolLease::class, 'contract_id');
    }
}
