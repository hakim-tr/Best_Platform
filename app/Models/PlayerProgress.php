<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerProgress extends Model
{
    protected $fillable = [
        'player_id',
        'level_id',
        'score',
        'completed'
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
