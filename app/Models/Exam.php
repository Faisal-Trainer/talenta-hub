<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'min_score',
        'reward_exp',
        'reward_merit',
        'required_level',
        'project_instructions',
        'reward_level_up'
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function userExams()
    {
        return $this->hasMany(UserExam::class);
    }
}
