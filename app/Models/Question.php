<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        // 'level_id',
        // 'question_text',
        // 'image',
        // 'audio',
        // 'correct_answer'
         'question',
        'option1',
        'option2',
        'option3',
        'correct_answer',
        'level'
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
