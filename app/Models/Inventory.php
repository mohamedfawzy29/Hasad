<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    protected $fillable = [
        'manager_id',
    ];

    public function inventoryManager(): BelongsTo
    {
        return $this->belongsTo(InventoryManager::class, 'manager_id', 'manager_id');
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class, 'inventory_id');
    }
}
