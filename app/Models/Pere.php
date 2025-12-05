<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pere extends Model
{
    use HasFactory;

    // اسم الجدول

    // الأعمدة القابلة للتعبئة
    protected $fillable = [
        'name',
        'prenom',
        'email',
        'password',
        'code',
    ];

    // علاقة الأب مع التقدم ديال الأبناء
   protected $table = 'table_pere';

    public function children()
    {
        return $this->hasMany(child::class, 'code_pere', 'code');
    }

      public function games()
    {
        return $this->hasMany(Game::class, 'child_id');
    }
}
