<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Marketplace extends Model
{
    protected $fillable = [
        'manager_id',
    ];

    public function marketplaceManager(): BelongsTo
    {
        return $this->belongsTo(MarketplaceManager::class, 'manager_id', 'manager_id');
    }

    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class, 'marketplace_id');
    }
}
