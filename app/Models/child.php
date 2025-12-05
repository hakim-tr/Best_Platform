<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pere; 

class Child extends Model
{
    use HasFactory;

    protected $table = 'table_child';

    protected $fillable = [
        'name',
        'prenom',
        'email',
        'password',
        'code_pere',
    ];

    
    public function pere()
    {
        return $this->belongsTo(Pere::class, 'code_pere', 'code');
    }
   

     public function games()
    {
        return $this->hasMany(Game::class, 'child_id');
    }
}
