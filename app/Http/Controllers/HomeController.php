<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Тестовые данные для расписания
        $schedules = [
            (object) [
                'route' => (object) [
                    'departure_city' => 'Москва',
                    'arrival_city' => 'Санкт-Петербург'
                ],
                'departure_time' => now()->addDay(),
                'bus' => (object) [
                    'model' => 'ПАЗ-3205',
                    'total_seats' => 25
                ],
                'price' => 2500,
                'available_seats' => 15
            ],
            (object) [
                'route' => (object) [
                    'departure_city' => 'Москва',
                    'arrival_city' => 'Казань'
                ],
                'departure_time' => now()->addDays(2),
                'bus' => (object) [
                    'model' => 'ЛИАЗ-5292',
                    'total_seats' => 30
                ],
                'price' => 3200,
                'available_seats' => 8
            ],
            (object) [
                'route' => (object) [
                    'departure_city' => 'Красноярск',
                    'arrival_city' => 'Агинское'
                ],
                'departure_time' => now()->addDays(3),
                'bus' => (object) [
                    'model' => 'МАЗ-256',
                    'total_seats' => 40
                ],
                'price' => 1500,
                'available_seats' => 20
            ]
        ];
            
        return view('home', compact('schedules', 'user'));
    }
}