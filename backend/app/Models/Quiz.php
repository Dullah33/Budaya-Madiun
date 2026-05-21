<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quizzes';
    protected $fillable = [
        'location_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
    public function results()
    {
        return $this->hasMany(QuizResult::class);
    }
}
