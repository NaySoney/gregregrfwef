<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Тестовые данные для расписания
        $schedules = [
            [
                'from' => 'Москва',
                'to' => 'Санкт-Петербург',
                'departure' => '08:00',
                'arrival' => '13:00',
                'price' => 2500,
                'seats' => 15,
                'bus' => 'ПАЗ-3205'
            ],
            [
                'from' => 'Москва',
                'to' => 'Казань',
                'departure' => '10:30',
                'arrival' => '18:00',
                'price' => 3200,
                'seats' => 8,
                'bus' => 'ЛИАЗ-5292'
            ],
            [
                'from' => 'Красноярск',
                'to' => 'Агинское',
                'departure' => '15:30',
                'arrival' => '18:57',
                'price' => 1500,
                'seats' => 19,
                'bus' => 'ПАЗ-3205'
            ],
            [
                'from' => 'Красноярск',
                'to' => 'Вятка',
                'departure' => '17:10',
                'arrival' => '20:37',
                'price' => 1800,
                'seats' => 12,
                'bus' => 'МАЗ-256'
            ],
        ];

        $regions = [
            (object) ['id' => 1, 'name' => 'Красноярский край'],
            (object) ['id' => 2, 'name' => 'Московская область'],
            (object) ['id' => 3, 'name' => 'Санкт-Петербург']
        ];

        $stations = [
            (object) ['id' => 1, 'name' => 'Красноярск АВ', 'city' => 'Красноярск'],
            (object) ['id' => 2, 'name' => 'Красноярск МАВ', 'city' => 'Красноярск'],
            (object) ['id' => 3, 'name' => 'Москва Щёлковский', 'city' => 'Москва']
        ];

        return view('schedule', compact('schedules', 'regions', 'stations'));
    }
    
    public function searchSchedule(Request $request)
    {
        // Просто возвращаем те же данные
        return $this->index();
    }
}