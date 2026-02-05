<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = [
        'model',
        'total_seats',
        'comfort_level',
        'year',
        'status',
    ];

    protected $casts = [
        'year' => 'integer',
        'total_seats' => 'integer',
    ];
}