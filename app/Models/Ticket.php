<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'ticket_number',
        'passenger_name',
        'passenger_passport',
        'seat_number',
        'tariff',
        'price',
        'route_from',
        'route_to',
        'departure_time',
        'arrival_time',
        'status'
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'price' => 'decimal:2'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getTariffRuAttribute()
    {
        $tariffs = [
            'adult' => 'Полный',
            'child' => 'Детский',
            'student' => 'Студенческий',
            'pensioner' => 'Пенсионный'
        ];
        
        return $tariffs[$this->tariff] ?? $this->tariff;
    }
}