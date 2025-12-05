<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Player extends Authenticatable
{
    protected $fillable = [
        'name',
        'current_level',
        'score'
    ];

    public function progress()
    {
        return $this->hasMany(PlayerProgress::class);
    }
}
