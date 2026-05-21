<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationMedia extends Model
{
    protected $table = 'location_media';
    protected $fillable = ['location_id', 'type', 'file_path', 'caption', 'order'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
