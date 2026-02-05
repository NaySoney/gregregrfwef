<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | Stark Industries</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Общие стили */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(0deg, #F8F9FA 0%, #F8F9FA 100%);
            min-height: 100vh;
        }
        
        /* Шапка с навигацией */
        .header {
            width: 100%;
            padding: 20px 40px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .header-content {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
            text-decoration: none;
        }
        
        .logo-blue {
            color: #0D6EFD;
            font-size: 30.8px;
            font-weight: 700;
        }
        
        .logo-dark {
            color: #212529;
            font-size: 30.8px;
            font-weight: 700;
        }
        
        .main-nav {
            display: flex;
            gap: 24px;
        }
        
        .nav-link {
            color: #333333;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
        }
        
        .nav-link.active {
            color: #0D6EFD;
            font-weight: 700;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #0D6EFD;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 15.4px;
            font-weight: 700;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            color: #333333;
            font-size: 15.6px;
            font-weight: 700;
        }
        
        .user-email {
            color: #666666;
            font-size: 13.5px;
            font-weight: 400;
        }
        
        /* Основной контент */
        .main-content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
        }
        
        /* Сайдбар */
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 24px;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .menu-item {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 8px;
            cursor: pointer;
            color: #333333;
            font-size: 15.1px;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
        }
        
        .menu-item.active {
            background: #E7F1FF;
            color: #0D6EFD;
            font-weight: 700;
        }
        
        .menu-item:hover {
            background: #F8F9FA;
        }
        
        /* Основной контент */
        .profile-content {
            flex: 1;
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 30px;
        }
        
        .section-title {
            color: #212529;
            font-size: 23.8px;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 11px;
            border-bottom: 1px solid #EEEEEE;
        }
        
        /* Личные данные */
        .personal-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #F8F9FA;
            border-radius: 10px;
            padding: 16px;
        }
        
        .info-label {
            color: #666666;
            font-size: 14.1px;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #333333;
            font-size: 17.6px;
            font-weight: 700;
        }
        
        /* Кнопка редактирования */
        .edit-button {
            display: inline-block;
            background: white;
            color: #0D6EFD;
            border: 2px solid #0D6EFD;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13.2px;
            font-weight: 700;
            margin-bottom: 40px;
            transition: all 0.3s;
        }
        
        .edit-button:hover {
            background: #0D6EFD;
            color: white;
        }
        
        /* Стили для заказов */
        .orders-container {
            margin-top: 20px;
        }
        
        .order-item {
            padding: 20px;
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            margin-bottom: 16px;
            transition: all 0.3s;
        }
        
        .order-item:hover {
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .order-number {
            color: #333333;
            font-size: 17.2px;
            font-weight: 700;
        }
        
        .order-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }
        
        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }
        
        .status-paid {
            background: #D4EDDA;
            color: #155724;
        }
        
        .status-cancelled {
            background: #F8D7DA;
            color: #721C24;
        }
        
        .order-details {
            color: #666666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .order-passengers {
            background: #F8F9FA;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .passenger-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #EEEEEE;
        }
        
        .passenger-item:last-child {
            border-bottom: none;
        }
        
        .order-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-primary {
            background: #0D6EFD;
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            background: #0b5ed7;
        }
        
        .btn-secondary {
            background: white;
            color: #0D6EFD;
            border: 1px solid #0D6EFD;
        }
        
        .btn-secondary:hover {
            background: #F0F7FF;
        }
        
        .empty-orders {
            text-align: center;
            padding: 40px 20px;
            color: #666666;
        }
        
        .empty-icon {
            font-size: 48px;
            color: #DDDDDD;
            margin-bottom: 20px;
        }
        
        /* Футер */
        .footer {
            width: 100%;
            padding: 30px;
            border-top: 1px solid #EEEEEE;
            margin-top: 40px;
        }
        
        .footer-text {
            color: #666666;
            font-size: 14.8px;
            text-align: center;
        }
        
        /* Адаптивность */
        @media (max-width: 900px) {
            .main-content {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
            
            .personal-info-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .main-nav {
                order: 3;
                margin-top: 20px;
            }
            
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .order-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="header-content">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </a>
            
            <nav class="main-nav">
                <a href="{{ route('home') }}" class="nav-link">Главная</a>
                <a href="{{ route('schedule') }}" class="nav-link">Расписание</a>
                <a href="{{ route('order.create') }}" class="nav-link">Купить билет</a>
                <a href="{{ route('contacts') }}" class="nav-link">Контакты</a>
            </nav>
            
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->full_name ?? 'П', 0, 2)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ $user->full_name ?? 'Иван Петров' }}</div>
                    <div class="user-email">{{ $user->email ?? 'ivan@example.com' }}</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <!-- Сайдбар -->
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="{{ route('profile.index') }}" class="menu-item active">Профиль</a></li>
                <li><a href="{{ route('profile.orders') }}" class="menu-item">Мои заказы</a></li>
                <li><a href="{{ route('profile.feedback') }}" class="menu-item">Мои обращения</a></li>
                <li><a href="{{ route('profile.edit') }}" class="menu-item">Настройки</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="menu-item" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                            Выйти
                        </button>
                    </form>
                </li>
            </ul>
        </div>
        
        <!-- Основной контент -->
        <div class="profile-content">
            <h2 class="section-title">Личные данные</h2>
            
            <!-- Сообщения об успехе/ошибке -->
            @if(session('success'))
                <div style="background: #d1e7dd; color: #0f5132; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div style="background: #f8d7da; color: #842029; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('error') }}
                </div>
            @endif
            
            <!-- Личная информация -->
            <div class="personal-info-grid">
                <div class="info-card">
                    <div class="info-label">ФИО</div>
                    <div class="info-value">{{ $user->full_name ?? 'Не указано' }}</div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">Телефон</div>
                    <div class="info-value">{{ $user->phone ?? '+7 (999) 123-45-67' }}</div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $user->email ?? 'ivan@example.com' }}</div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">Паспорт</div>
                    <div class="info-value">{{ $user->passport_number ?? '4510 123456' }}</div>
                </div>
            </div>
            
            <a href="{{ route('profile.edit') }}" class="edit-button">
                <i class="fas fa-edit"></i> Редактировать профиль
            </a>
            
            <h2 class="section-title">Мои заказы</h2>
            
            <!-- Список заказов -->
            <div class="orders-container">
                @if($orders->count() > 0)
                    @foreach($orders as $order)
                    <div class="order-item">
                        <div class="order-header">
                            <div class="order-number">Заказ №{{ $order->order_number }}</div>
                            <div class="order-status status-{{ $order->status }}">
                                @php
                                    $statusText = 'Ожидает оплаты';
                                    if($order->status == 'paid') {
                                        $statusText = 'Оплачен';
                                    } elseif($order->status == 'cancelled') {
                                        $statusText = 'Отменён';
                                    }
                                @endphp
                                {{ $statusText }}
                            </div>
                        </div>
                        
                        <div class="order-details">
                            <strong>Маршрут:</strong> {{ $order->route_from }} → {{ $order->route_to }}<br>
                            <strong>Дата отправления:</strong> {{ $order->departure_time->format('d.m.Y H:i') }}<br>
                            <strong>Количество пассажиров:</strong> {{ $order->total_passengers }}<br>
                            <strong>Сумма:</strong> {{ number_format($order->total_amount, 0, '', ' ') }} ₽
                            @if($order->payment_method)
                            <br><strong>Способ оплаты:</strong> 
                                @if($order->payment_method == 'card')
                                    Банковская карта
                                @elseif($order->payment_method == 'mobile')
                                    Мобильный платёж
                                @elseif($order->payment_method == 'yandex')
                                    ЮMoney
                                @else
                                    {{ $order->payment_method }}
                                @endif
                            @endif
                        </div>
                        
                        @if($order->tickets->count() > 0)
                        <div class="order-passengers">
                            <h4 style="color: #333333; font-size: 16px; font-weight: 700; margin-bottom: 10px;">Пассажиры:</h4>
                            @foreach($order->tickets as $ticket)
                            <div class="passenger-item">
                                <div>
                                    {{ $ticket->passenger_name }} 
                                    @php
                                        $tariffText = 'Полный';
                                        if($ticket->tariff == 'child') {
                                            $tariffText = 'Детский';
                                        } elseif($ticket->tariff == 'student') {
                                            $tariffText = 'Студенческий';
                                        } elseif($ticket->tariff == 'pensioner') {
                                            $tariffText = 'Пенсионный';
                                        }
                                    @endphp
                                    ({{ $tariffText }})
                                    <br>
                                    <small>Паспорт: {{ $ticket->passenger_passport }}, Место: {{ $ticket->seat_number }}</small>
                                </div>
                                <div>
                                    {{ number_format($ticket->price, 0, '', ' ') }} ₽
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        <div class="order-actions">
                            @if($order->status === 'paid')
                            <a href="#" class="action-btn btn-primary">
                                <i class="fas fa-print"></i> Распечатать билет
                            </a>
                            @endif
                            
                            @if($order->status === 'pending')
                            <a href="{{ route('payment.index', ['order_id' => $order->id]) }}" class="action-btn btn-primary">
                                <i class="fas fa-credit-card"></i> Оплатить
                            </a>
                            @endif
                            
                            @if($order->status === 'paid')
                            <a href="#" class="action-btn btn-secondary">
                                <i class="fas fa-info-circle"></i> Детали
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Пагинация -->
                    @if($orders->hasPages())
                    <div style="padding: 20px; display: flex; justify-content: center; gap: 10px;">
                        @if(!$orders->onFirstPage())
                            <a href="{{ $orders->previousPageUrl() }}" class="action-btn btn-secondary">
                                <i class="fas fa-chevron-left"></i> Назад
                            </a>
                        @endif
                        
                        <span style="padding: 8px 16px; color: #666;">Страница {{ $orders->currentPage() }} из {{ $orders->lastPage() }}</span>
                        
                        @if($orders->hasMorePages())
                            <a href="{{ $orders->nextPageUrl() }}" class="action-btn btn-secondary">
                                Вперед <i class="fas fa-chevron-right"></i>
                            </a>
                        @endif
                    </div>
                    @endif
                @else
                <div class="empty-orders">
                    <div class="empty-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h3 style="color: #666666; margin-bottom: 10px;">У вас пока нет заказов</h3>
                    <p style="color: #999999; margin-bottom: 20px;">Купите свой первый билет!</p>
                    <a href="{{ route('schedule') }}" class="action-btn btn-primary" style="display: inline-block;">
                        <i class="fas fa-search"></i> Найти рейс
                    </a>
                </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Личный кабинет.</p>
    </footer>
</body>
</html>