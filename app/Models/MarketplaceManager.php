<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketplaceManager extends Model
{
    protected $primaryKey = 'manager_id';
    public $incrementing = false;

    protected $fillable = [
        'manager_id',
    ];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Manager::class, 'manager_id', 'user_id');
    }

    public function marketplaces(): HasMany
    {
        return $this->hasMany(Marketplace::class, 'manager_id', 'manager_id');
    }
}
