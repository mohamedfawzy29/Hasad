<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    protected $fillable = [
        'sender_id',
        'type',
        'description',
        'date',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function inventoryReport(): HasOne
    {
        return $this->hasOne(InventoryReport::class, 'report_id');
    }

    public function marketplaceReport(): HasOne
    {
        return $this->hasOne(MarketplaceReport::class, 'report_id');
    }

    public function inspectionReport(): HasOne
    {
        return $this->hasOne(InspectionReport::class, 'report_id');
    }
}
