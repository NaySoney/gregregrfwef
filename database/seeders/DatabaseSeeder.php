<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;
use App\Models\Bus;
use App\Models\Schedule;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Создаем тестовый маршрут
        $route = Route::firstOrCreate(
            ['id' => 1],
            [
                'departure_city' => 'Москва',
                'arrival_city' => 'Санкт-Петербург',
                'distance_km' => 700,
                'travel_time_hours' => 5,
                'status' => 'active',
            ]
        );

        // Создаем тестовый автобус
        $bus = Bus::firstOrCreate(
            ['id' => 1],
            [
                'model' => 'ПАЗ-3205',
                'total_seats' => 30,
                'comfort_level' => 'comfort',
                'year' => 2022,
                'status' => 'active',
            ]
        );

        // Создаем тестовое расписание
        Schedule::firstOrCreate(
            ['id' => 1],
            [
                'route_id' => $route->id,
                'departure_time' => now()->addDay(),
                'arrival_time' => now()->addDay()->addHours(5),
                'bus_id' => $bus->id,
                'price' => 2500.00,
                'available_seats' => 15,
                'operating_days' => 'daily',
            ]
        );
    }
}