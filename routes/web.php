<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Auth;

// Главная страница
Route::get('/', function () {
    return Auth::check() ? redirect()->route('home') : view('welcome');
})->name('welcome');

// Домашняя страница для авторизованных
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Публичные маршруты
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Защищенные маршруты
Route::middleware(['auth'])->group(function () {
    // Заказы
    Route::get('/order/select-route', [OrderController::class, 'selectRoute'])->name('order.select-route');
    Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    
    // Профиль
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/feedback', [ProfileController::class, 'feedback'])->name('profile.feedback');
        Route::get('/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    });
    
    // Оплата
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
    
    // Обратная связь
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});

// Тестовый маршрут
Route::get('/test', function () {
    return response()->json(['message' => 'API работает', 'status' => 'success', 'timestamp' => now()]);
});