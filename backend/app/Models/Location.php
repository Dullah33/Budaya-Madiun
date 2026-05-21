<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';
    protected $fillable = [
        'name',
        'type',
        'description',
        'history',
        'address',
        'latitude',
        'longitude',
        'open_hour',
        'contact',
        'language',
        'is_active'
    ];

    public function media()
    {
        return $this->hasMany(LocationMedia::class);
    }
    public function qrCodes()
    {
        return $this->hasMany(QrCode::class);
    }
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
    public function foodSpecialties()
    {
        return $this->hasMany(FoodSpecialty::class);
    }
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
    public function visitLogs()
    {
        return $this->hasMany(VisitLog::class);
    }
}
