<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Manager extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'specialty',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function agriculturalEngineer(): HasOne
    {
        return $this->hasOne(AgriculturalEngineer::class, 'manager_id', 'user_id');
    }

    public function inventoryManager(): HasOne
    {
        return $this->hasOne(InventoryManager::class, 'manager_id', 'user_id');
    }

    public function marketplaceManager(): HasOne
    {
        return $this->hasOne(MarketplaceManager::class, 'manager_id', 'user_id');
    }
}
