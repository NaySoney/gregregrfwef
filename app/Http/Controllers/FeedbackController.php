<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        // Валидация данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            // Создаем запись обратной связи
            $feedback = Feedback::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'phone' => $validated['phone'] ?? null,
                'user_id' => Auth::id(),
                'status' => 'new'
            ]);

            // Определяем, откуда пришел запрос (из модального окна или формы контактов)
            $referer = $request->header('referer');
            
            if (strpos($referer, '/profile/feedback') !== false) {
                // Если отправлено из личного кабинета - возвращаем на страницу обращений
                return redirect()->route('profile.feedback')
                    ->with('success', 'Обращение успешно отправлено!')
                    ->with('feedback_id', $feedback->id);
            } else {
                // Если отправлено из раздела контактов - возвращаем на контакты
                return redirect()->route('contacts')
                    ->with('success', 'Сообщение успешно отправлено!')
                    ->with('feedback_id', $feedback->id);
            }

        } catch (\Exception $e) {
            Log::error('Feedback save error: ' . $e->getMessage());
            
            // Возвращаем обратно с ошибкой
            return back()
                ->withInput()
                ->with('error', 'Произошла ошибка при отправке сообщения. Пожалуйста, попробуйте еще раз.');
        }
    }
}