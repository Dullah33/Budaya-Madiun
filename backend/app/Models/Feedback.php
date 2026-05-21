<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';
    protected $fillable = ['location_id', 'visitor_name', 'rating', 'comment', 'is_approved'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
