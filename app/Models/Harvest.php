<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Harvest extends Model
{
    protected $fillable = [
        'member_id',
        'name',
        'quantity',
        'quality',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'user_id');
    }
}
