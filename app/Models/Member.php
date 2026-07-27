<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'number_of_plots',
        'cash_balance',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function volunteer(): HasOne
    {
        return $this->hasOne(Volunteer::class, 'member_id', 'user_id');
    }

    public function plotLodger(): HasOne
    {
        return $this->hasOne(PlotLodger::class, 'member_id', 'user_id');
    }

    public function plotLeases(): HasMany
    {
        return $this->hasMany(PlotLease::class, 'member_id', 'user_id');
    }

    public function toolLeases(): HasMany
    {
        return $this->hasMany(ToolLease::class, 'member_id', 'user_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'member_id', 'user_id');
    }
}
