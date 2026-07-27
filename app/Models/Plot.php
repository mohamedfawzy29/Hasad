<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plot extends Model
{
    protected $fillable = [
        'admin_id',
        'size',
        'type',
        'description',
        'location',
        'soilHealth',
        'status',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function plotLeases(): HasMany
    {
        return $this->hasMany(PlotLease::class, 'plot_id');
    }
}
