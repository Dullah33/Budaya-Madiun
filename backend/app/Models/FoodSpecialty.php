<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSpecialty extends Model
{
    protected $table = 'food_specialties';
    protected $fillable = ['location_id', 'name', 'description', 'price_range', 'image_path'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
