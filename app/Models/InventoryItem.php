<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InventoryItem extends Model
{
    protected $fillable = [
        'inventory_id',
        'name',
        'quantity',
        'status',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    public function tool(): HasOne
    {
        return $this->hasOne(Tool::class, 'item_id');
    }

    public function seed(): HasOne
    {
        return $this->hasOne(Seed::class, 'item_id');
    }
}
