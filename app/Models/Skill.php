<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
            protected $fillable = [
        'user_id',
        'nama_skill',
        'tingkat_kemampuan',
        'kategori',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
