<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Получаем реальные заказы пользователя из базы данных
        // Используем paginate вместо get для пагинации
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10); // Изменено с get() на paginate()
    
        return view('profile.index', compact('user', 'orders'));
    }

    public function feedback()
    {
        $user = Auth::user();
        
        // Получаем обращения пользователя
        $feedbacks = \App\Models\Feedback::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('profile.feedback', compact('user', 'feedbacks'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function orders()
    {
        $user = Auth::user();
        $orders = Order::with('tickets', 'payment')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('profile.orders', compact('user', 'orders'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'passport_number' => 'nullable|string|max:20'
        ]);

        $user->update($validated);

        return redirect()->route('profile.index')->with('success', 'Профиль успешно обновлен!');
    }
}