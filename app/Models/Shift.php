<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Shift extends Model
{
    protected $fillable = [
        'admin_id',
        'tasks',
        'volunteers',
        'date',
        'startTime',
        'endTime',
        'completed_by',
    ];

    protected $casts = [
        'tasks' => 'array',
        'volunteers' => 'array',
        'completed_by' => 'array',
    ];

    protected function hours(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->startTime || !$this->endTime) return 0;
                $start = Carbon::parse($this->startTime);
                $end = Carbon::parse($this->endTime);
                return $start->diffInHours($end);
            },
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
