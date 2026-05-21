<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitLog extends Model
{
    public $timestamps = false;
    protected $table = 'visit_logs';
    protected $fillable = ['qr_code_id', 'location_id', 'visited_at', 'ip_address', 'device_info'];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
