<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $orderId = $request->session()->get('order_id');
        $order = Order::with('tickets')->find($orderId);
        
        if (!$order) {
            // Попробуем получить order_id из GET-параметра
            $orderId = $request->input('order_id');
            $order = Order::with('tickets')->find($orderId);
        }

        if (!$order) {
            return redirect()->route('order.select-route')->with('error', 'Заказ не найден. Пожалуйста, выберите рейс.');
        }

        return view('payment.index', compact('order'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:card,mobile,yandex',
            'card_number' => 'required_if:payment_method,card|nullable|string',
            'card_holder' => 'required_if:payment_method,card|nullable|string|max:255',
            'expiry_date' => 'required_if:payment_method,card|nullable|string',
            'cvv' => 'required_if:payment_method,card|nullable|string',
        ]);

        $order = Order::find($validated['order_id']);
        
        if (!$order || $order->user_id !== Auth::id()) {
            return back()->with('error', 'Заказ не найден или доступ запрещен');
        }

        if ($order->status === 'paid') {
            return redirect()->route('payment.success', $order->id);
        }

        // Создаем платеж
        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'TRX-' . time() . rand(1000, 9999),
            'payment_method' => $validated['payment_method'],
            'amount' => $order->total_amount,
            'status' => 'completed',
            'payment_details' => json_encode([
                'card_number' => isset($validated['card_number']) ? substr($validated['card_number'], -4) : null,
                'card_holder' => $validated['card_holder'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
            ])
        ]);

        // Обновляем статус заказа
        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $validated['payment_method']
        ]);

        $request->session()->forget('order_id');

        return redirect()->route('payment.success', $order->id);
    }

    public function success($orderId)
    {
        $order = Order::with(['tickets', 'payment'])->find($orderId);
        
        if (!$order || $order->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Заказ не найден');
        }

        return view('payment.success', compact('order'));
    }
}