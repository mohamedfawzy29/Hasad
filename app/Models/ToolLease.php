<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToolLease extends Model
{
    protected $primaryKey = 'contract_id';
    public $incrementing = false;

    protected $fillable = [
        'contract_id',
        'tool_id',
        'member_id',
    ];

    public function leaseContract(): BelongsTo
    {
        return $this->belongsTo(LeaseContract::class, 'contract_id');
    }

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class, 'tool_id', 'item_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'user_id');
    }
}
