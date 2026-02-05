<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Stark Industries')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Общие стили для всех страниц */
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
        
        /* Основной контент */
        .main-content {
            padding-top: 117px;
            max-width: 1440px;
            margin: 0 auto;
        }
        
        /* Футер */
        .footer {
            width: 100%;
            border-top: 1px #EEEEEE solid;
            margin-top: 40px;
            padding: 31px 0;
            text-align: center;
        }
        
        .footer-text {
            color: #666666;
            font-size: 15.1px;
            margin-bottom: 8px;
        }
        
        .footer-contact {
            color: #666666;
            font-size: 14.4px;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .header-content {
                padding: 0 20px;
            }
            
            .main-nav {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="header-content">
            <a href="{{ url('/') }}" class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </a>
            
            <nav class="main-nav">
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Главная</a>
                <a href="{{ route('schedule') }}" class="nav-link {{ request()->is('schedule*') ? 'active' : '' }}">Расписание</a>
                @auth
                    <a href="{{ route('order.create') }}" class="nav-link {{ request()->is('order*') ? 'active' : '' }}">Купить билет</a>
                @endauth
                <a href="{{ route('contacts') }}" class="nav-link {{ request()->is('contacts*') ? 'active' : '' }}">Контакты</a>
            </nav>
            
            <div class="user-section">
                @auth
                    <!-- Если пользователь авторизован -->
                    <div class="user-avatar">
                        {{ substr(auth()->user()->full_name ?? 'П', 0, 2) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->full_name ?? 'Пользователь' }}</div>
                        <div class="user-email">
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 13px;">
                                    Выйти
                                </button>
                            </form>
                        </div>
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
        <!-- Отображение сообщений об успехе/ошибках -->
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 960px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 960px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>
    
    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Продажа электронных билетов.</p>
        <p class="footer-contact">+7 (918) 048-40-43 | support@starkindustries.ru</p>
    </footer>
    
    @stack('scripts')
</body>
</html>