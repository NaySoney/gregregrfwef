<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'bus_id',
        'departure_time',
        'arrival_time',
        'price',
        'available_seats',
        'operating_days',
        'is_active'
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'price' => 'decimal:2',
        'operating_days' => 'array',
        'is_active' => 'boolean'
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getFormattedDepartureTimeAttribute()
    {
        return $this->departure_time->format('d.m.Y H:i');
    }

    public function getFormattedArrivalTimeAttribute()
    {
        return $this->arrival_time->format('H:i');
    }
}