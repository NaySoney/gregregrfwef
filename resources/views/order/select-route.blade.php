<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Выбор рейса | Stark Industries</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
        
        /* Шапка */
        .header {
            width: 100%;
            height: 77px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        
        .header-content {
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 40px;
            height: 100%;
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
            font-size: 15.6px;
            font-weight: 500;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            background: #F8F9FA;
        }
        
        .nav-link.active {
            font-weight: 700;
            color: #0D6EFD;
            background: #E7F1FF;
        }
        
        .user-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .auth-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .auth-link {
            color: #333333;
            font-size: 15.6px;
            font-weight: 700;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .auth-link:hover {
            background: #F8F9FA;
        }
        
        .auth-link.login {
            color: #0D6EFD;
            border: 2px solid #0D6EFD;
            padding: 8px 24px;
            border-radius: 8px;
        }
        
        .auth-link.login:hover {
            background: #0D6EFD;
            color: white;
        }
        
        .auth-separator {
            color: #333333;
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
            padding-top: 117px;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .page-title {
            color: #212529;
            font-size: 31.6px;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .routes-list {
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            overflow: hidden;
        }
        
        .route-item {
            padding: 30px;
            border-bottom: 1px solid #EEEEEE;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }
        
        .route-item:hover {
            background: #F8F9FA;
        }
        
        .route-item:last-child {
            border-bottom: none;
        }
        
        .route-info {
            flex: 1;
        }
        
        .route-time {
            color: #212529;
            font-size: 26.4px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .route-cities {
            color: #212529;
            font-size: 18.1px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .route-details {
            color: #666666;
            font-size: 14.9px;
            margin-bottom: 3px;
        }
        
        .route-arrival {
            color: #666666;
            font-size: 15.6px;
            font-weight: 700;
        }
        
        .route-pricing {
            text-align: right;
        }
        
        .route-price {
            color: #212529;
            font-size: 23.4px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .route-price-child {
            color: #666666;
            font-size: 15.1px;
            margin-bottom: 15px;
        }
        
        .select-btn {
            padding: 12px 24px;
            background: #0D6EFD;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .select-btn:hover {
            background: #0b5ed7;
        }
        
        .footer {
            width: 100%;
            padding: 30px;
            border-top: 1px solid #EEEEEE;
            margin-top: 40px;
            text-align: center;
        }
        
        .footer-text {
            color: #666666;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .route-item {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .route-pricing {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="header-content">
            <a href="{{ Auth::check() ? route('home') : url('/') }}" class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </a>
            
            <nav class="main-nav">
                @auth
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
                    <a href="{{ route('order.select-route') }}" class="nav-link active">Купить билет</a>
                    <a href="{{ route('contacts') }}" class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
                @else
                    <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Главная</a>
                    <a href="{{ route('login') }}" class="nav-link">Купить билет</a>
                    <a href="{{ route('contacts') }}" class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
                @endauth
            </nav>
            
            <div class="user-section">
                @auth
                    <!-- Если пользователь авторизован -->
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->full_name ?? 'П', 0, 2)) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->full_name ?? 'Пользователь' }}</div>
                        <div class="user-email">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                @else
                    <!-- Если пользователь НЕ авторизован -->
                    <div class="auth-links">
                        <a href="{{ route('register') }}" class="auth-link">Регистрация</a>
                        <span class="auth-separator">|</span>
                        <a href="{{ route('login') }}" class="auth-link login">Вход</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <h1 class="page-title">Выбор рейса</h1>
        
        <div class="routes-list">
            @foreach($routes as $route)
            <div class="route-item">
                <div class="route-info">
                    <div class="route-time">
                        {{ $route['departure']->format('H:i') }}
                    </div>
                    <div class="route-cities">
                        {{ $route['from'] }} → {{ $route['to'] }}
                    </div>
                    <div class="route-details">
                        {{ $route['bus'] }}, {{ $route['seats'] }} мест, {{ $route['comfort'] }}
                    </div>
                    <div class="route-arrival">
                        Прибытие: {{ $route['arrival']->format('H:i') }}
                    </div>
                </div>
                <div class="route-pricing">
                    <div class="route-price">{{ $route['price_adult'] }} ₽</div>
                    <div class="route-price-child">Детский: {{ $route['price_child'] }} ₽</div>
                    <form method="GET" action="{{ route('order.create') }}">
                        <input type="hidden" name="route_id" value="{{ $route['id'] }}">
                        <button type="submit" class="select-btn">
                            <i class="fas fa-arrow-right"></i> Выбрать
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Все права защищены.</p>
    </footer>
</body>
</html>