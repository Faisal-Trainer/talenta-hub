<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'umkm_id',
        'talent_id',
        'created_by_id',
        'title',
        'description',
        'status',
        'is_recommendation',
        'reward_cash',
        'reward_merit',
        'escrow_amount',
        'category'
    ];

    public function umkm()
    {
        return $this->belongsTo(User::class, 'umkm_id');
    }

    public function talent()
    {
        return $this->belongsTo(User::class, 'talent_id');
    }

    public function applications()
    {
        return $this->hasMany(ProjectApplication::class);
    }
}
