<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function umkm()
    {
        return $this->belongsTo(User::class, 'umkm_id');
    }

    public function applications()
    {
        return $this->hasMany(ProjectApplication::class);
    }
}
