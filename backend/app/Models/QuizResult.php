<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    public $timestamps = false;
    protected $table = 'quiz_results';
    protected $fillable = ['visitor_name', 'score', 'total_questions', 'location_id'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
