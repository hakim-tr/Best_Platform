<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $table = 'games';

    protected $fillable = [
        'child_id',
        'level',
        'score',
        'question_index',
        'answers',
        'game_type', // جديد: يحدد نوع اللعبة (colorshapes, alphabet, ... )
    ];

    protected $casts = [
        'answers' => 'array', // باش Laravel يتعامل مع JSON مباشرة
    ];

    // علاقة مع الطفل
    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
