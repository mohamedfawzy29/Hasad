<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgriculturalEngineer extends Model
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
}
