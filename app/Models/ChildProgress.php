<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildProgress extends Model
{
    use HasFactory;

    // اسم الجدول

    // الأعمدة القابلة للتعبئة
    protected $fillable = [
        'child_name',
        'level',
        'question_index',
        'score',
        'parent_id',
        'prenom',
        'email',
        'password',
        'code_pere',
    ];

    public $timestamps = true;

    // علاقة التقدم مع الأب
        protected $table = 'child_progress';

    public function pere()
    {
        return $this->belongsTo(Pere::class, 'code_pere', 'code');
    }
}
