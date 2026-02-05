<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'departure_city',
        'arrival_city',
        'departure_station_id',
        'arrival_station_id',
        'distance_km'
    ];

    public function departureStation()
    {
        return $this->belongsTo(BusStation::class, 'departure_station_id');
    }

    public function arrivalStation()
    {
        return $this->belongsTo(BusStation::class, 'arrival_station_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
    
}