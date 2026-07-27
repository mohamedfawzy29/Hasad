<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlotLodger extends Model
{
    protected $primaryKey = 'member_id';
    public $incrementing = false;

    protected $fillable = [
        'member_id',
        'admin_id',
        'numberOfLeases',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'user_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
