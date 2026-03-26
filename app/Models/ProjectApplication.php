<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectApplication extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function talent()
    {
        return $this->belongsTo(User::class, 'talent_id');
    }
}
