<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'project_title',
        'project_type',
        'tanggal_mulai',
        'tanggal_akhir',
        'deskripsi',
    ];
    public function skill()
    {
        return $this->belongTo(User::class);
    }
}
        