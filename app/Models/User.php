<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    public function manager(): HasOne
    {
        return $this->hasOne(Manager::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function sentReports(): HasMany
    {
        return $this->hasMany(Report::class, 'sender_id');
    }

    // Admin relations
    public function managedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'admin_id');
    }

    public function assignedShifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'admin_id');
    }

    public function handledRequests(): HasMany
    {
        return $this->hasMany(Request::class, 'admin_id');
    }

    public function managedPlotLodgers(): HasMany
    {
        return $this->hasMany(PlotLodger::class, 'admin_id');
    }
    
    public function managedPlots(): HasMany
    {
        return $this->hasMany(Plot::class, 'admin_id');
    }
}
