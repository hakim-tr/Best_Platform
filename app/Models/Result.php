<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Result extends Model

{
    protected $fillable = ['child_id','level','score'];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}

