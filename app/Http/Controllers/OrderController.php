<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Страница выбора рейса
    public function selectRoute()
    {
        // Тестовые рейсы
        $routes = [
            [
                'id' => 1,
                'from' => 'Красноярск МАВ',
                'to' => 'Агинское',
                'departure' => now()->addDay()->setTime(15, 30),
                'arrival' => now()->addDay()->setTime(18, 57),
                'bus' => 'ПАЗ-3205',
                'seats' => 19,
                'comfort' => 'мягкий',
                'price_adult' => 1500,
                'price_child' => 1200
            ],
            [
                'id' => 2,
                'from' => 'Москва',
                'to' => 'Санкт-Петербург',
                'departure' => now()->addDay()->setTime(8, 0),
                'arrival' => now()->addDay()->setTime(13, 0),
                'bus' => 'ПАЗ-3205',
                'seats' => 15,
                'comfort' => 'стандартный',
                'price_adult' => 2500,
                'price_child' => 2000
            ],
            [
                'id' => 3,
                'from' => 'Москва',
                'to' => 'Казань',
                'departure' => now()->addDay()->setTime(10, 30),
                'arrival' => now()->addDay()->setTime(18, 0),
                'bus' => 'ЛИАЗ-5292',
                'seats' => 8,
                'comfort' => 'комфорт',
                'price_adult' => 3200,
                'price_child' => 2500
            ]
        ];

        return view('order.select-route', compact('routes'));
    }

    // Страница оформления заказа
    public function create(Request $request)
    {
        $routeId = $request->input('route_id', 1);
        
        // Получаем выбранный рейс
        $routes = [
            1 => [
                'id' => 1,
                'from' => 'Красноярск МАВ',
                'to' => 'Агинское',
                'departure' => now()->addDay()->setTime(15, 30),
                'arrival' => now()->addDay()->setTime(18, 57),
                'bus' => 'ПАЗ-3205',
                'seats' => 19,
                'comfort' => 'мягкий',
                'price_adult' => 1500,
                'price_child' => 1200
            ],
            2 => [
                'id' => 2,
                'from' => 'Москва',
                'to' => 'Санкт-Петербург',
                'departure' => now()->addDay()->setTime(8, 0),
                'arrival' => now()->addDay()->setTime(13, 0),
                'bus' => 'ПАЗ-3205',
                'seats' => 15,
                'comfort' => 'стандартный',
                'price_adult' => 2500,
                'price_child' => 2000
            ],
            3 => [
                'id' => 3,
                'from' => 'Москва',
                'to' => 'Казань',
                'departure' => now()->addDay()->setTime(10, 30),
                'arrival' => now()->addDay()->setTime(18, 0),
                'bus' => 'ЛИАЗ-5292',
                'seats' => 8,
                'comfort' => 'комфорт',
                'price_adult' => 3200,
                'price_child' => 2500
            ]
        ];

        $selectedRoute = $routes[$routeId] ?? $routes[1];

        return view('order.create', compact('selectedRoute'));
    }

    // Сохранение заказа
    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_id' => 'required|integer',
            'buyer_name' => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:20',
            'buyer_email' => 'required|email|max:255',
            'passengers' => 'required|array|min:1',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.passport' => 'required|string|max:20',
            'passengers.*.seat' => 'required|integer|min:1|max:50',
            'passengers.*.tariff' => 'required|in:adult,child,student,pensioner',
        ]);

        DB::beginTransaction();
        try {
            // Определяем рейс
            $routes = [
                1 => ['from' => 'Красноярск МАВ', 'to' => 'Агинское', 'departure' => now()->addDay()->setTime(15, 30), 'arrival' => now()->addDay()->setTime(18, 57)],
                2 => ['from' => 'Москва', 'to' => 'Санкт-Петербург', 'departure' => now()->addDay()->setTime(8, 0), 'arrival' => now()->addDay()->setTime(13, 0)],
                3 => ['from' => 'Москва', 'to' => 'Казань', 'departure' => now()->addDay()->setTime(10, 30), 'arrival' => now()->addDay()->setTime(18, 0)]
            ];

            $route = $routes[$validated['route_id']] ?? $routes[1];

            // Создаем заказ
            $order = Order::create([
                'order_number' => 'ORD-' . time() . rand(100, 999),
                'user_id' => Auth::id(),
                'route_from' => $route['from'],
                'route_to' => $route['to'],
                'departure_time' => $route['departure'],
                'arrival_time' => $route['arrival'],
                'total_passengers' => count($validated['passengers']),
                'total_amount' => $this->calculateTotal($validated['passengers']),
                'status' => 'pending',
                'passenger_info' => json_encode([
                    'buyer' => [
                        'name' => $validated['buyer_name'],
                        'phone' => $validated['buyer_phone'],
                        'email' => $validated['buyer_email']
                    ],
                    'passengers' => $validated['passengers']
                ]),
            ]);

            // Создаем билеты
            foreach ($validated['passengers'] as $index => $passenger) {
                $ticketPrice = $this->getTicketPrice($passenger['tariff']);
                
                Ticket::create([
                    'order_id' => $order->id,
                    'ticket_number' => 'TKT-' . time() . rand(1000, 9999) . $index,
                    'passenger_name' => $passenger['name'],
                    'passenger_passport' => $passenger['passport'],
                    'seat_number' => $passenger['seat'],
                    'tariff' => $passenger['tariff'],
                    'price' => $ticketPrice,
                    'route_from' => $route['from'],
                    'route_to' => $route['to'],
                    'departure_time' => $route['departure'],
                    'arrival_time' => $route['arrival'],
                    'status' => 'active'
                ]);
            }

            DB::commit();

            return redirect()->route('payment.index')->with([
                'order_id' => $order->id,
                'success' => 'Заказ успешно создан! Перейдите к оплате.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Ошибка при создании заказа: ' . $e->getMessage());
        }
    }

    private function calculateTotal($passengers)
    {
        $total = 0;
        $onlineFee = 150; // Сбор за онлайн-продажу
        
        foreach ($passengers as $passenger) {
            $total += $this->getTicketPrice($passenger['tariff']);
        }
        
        return $total + $onlineFee;
    }

    private function getTicketPrice($tariff)
    {
        $prices = [
            'adult' => 1500,
            'child' => 1200,
            'student' => 1300,
            'pensioner' => 1250
        ];
        
        return $prices[$tariff] ?? 1500;
    }
}