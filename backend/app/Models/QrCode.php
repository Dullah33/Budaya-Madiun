<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $table = 'qr_codes';
    protected $fillable = ['location_id', 'qr_code', 'qr_image_path', 'is_active'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
    public function visitLogs()
    {
        return $this->hasMany(VisitLog::class);
    }
}
