<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BenefitClaim extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function benefit()
    {
        return $this->belongsTo(Benefit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
