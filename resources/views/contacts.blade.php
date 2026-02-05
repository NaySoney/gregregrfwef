<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты | Stark Industries</title>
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
        
        /* Шапка (унифицированная) */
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
        
        /* Стили для авторизованного пользователя */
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
        
        .user-profile {
            position: relative;
            cursor: pointer;
        }
        
        .user-info-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .user-info-wrapper:hover {
            background: #F8F9FA;
        }
        
        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            width: 200px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            z-index: 1000;
            display: none;
            margin-top: 5px;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        
        .user-dropdown.active {
            display: block;
            animation: dropdownFade 0.2s ease;
        }
        
        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            text-decoration: none;
            color: #333;
            transition: background 0.3s;
            border-bottom: 1px solid #f8f9fa;
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }
        
        .dropdown-item:hover {
            background: #F8F9FA;
            color: #0D6EFD;
        }
        
        .dropdown-item i {
            width: 20px;
            color: #666;
        }
        
        .dropdown-divider {
            height: 1px;
            background: #e9ecef;
            margin: 5px 0;
        }
        
        .logout-btn {
            color: #dc3545 !important;
        }
        
        .logout-btn i {
            color: #dc3545 !important;
        }
        
        .logout-btn:hover {
            color: #dc3545 !important;
            background: #f8f9fa !important;
        }
        
        .dropdown-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 999;
            display: none;
        }
        
        .dropdown-overlay.active {
            display: block;
        }
        
        /* Основной контент */
        .main-content {
            padding-top: 117px;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .page-title {
            color: #212529;
            font-size: 30.6px;
            font-weight: 700;
            margin-bottom: 30px;
        }
        
        /* Табы */
        .tabs {
            border-bottom: 1px solid #DDDDDD;
            margin-bottom: 30px;
        }
        
        .tab {
            padding: 12px 24px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            color: #666666;
            font-size: 15.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: #0D6EFD;
            border-bottom-color: #0D6EFD;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Карточки контактов */
        .contacts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .contact-card {
            background: #F8F9FA;
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            padding: 25px;
        }
        
        .contact-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .contact-icon {
            color: #0D6EFD;
            font-size: 18.7px;
        }
        
        .contact-title {
            color: #212529;
            font-size: 18.7px;
            font-weight: 700;
        }
        
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-icon {
            color: #0D6EFD;
            font-size: 16px;
            width: 20px;
        }
        
        .info-text {
            color: #333333;
            font-size: 14.9px;
        }
        
        /* Карта */
        .map-placeholder {
            height: 220px;
            background: #F8F9FA;
            border: 1px solid #000000;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 30px;
        }
        
        .map-icon {
            font-size: 32px;
            color: #000000;
            margin-bottom: 10px;
        }
        
        .map-text {
            color: #000000;
            font-size: 15.6px;
            font-weight: 700;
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
            font-size: 15px;
            text-align: center;
        }
        
        /* Новые стили для обратной связи */
        .feedback-form {
            background: white;
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            padding: 30px;
            margin-top: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #212529;
            font-weight: 600;
            font-size: 15px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #0D6EFD;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .btn-primary {
            background: #0D6EFD;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-primary:hover {
            background: #0b5ed7;
        }
        
        .btn-primary:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        
        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
        
        /* Стили для точек продаж */
        .sales-points-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 20px;
        }
        
        .sales-point-card {
            background: white;
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            padding: 25px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .sales-point-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .sales-point-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        
        .sales-point-icon {
            width: 40px;
            height: 40px;
            background: #E7F1FF;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0D6EFD;
            font-size: 18px;
        }
        
        .sales-point-title {
            color: #212529;
            font-size: 18px;
            font-weight: 700;
        }
        
        .sales-point-info {
            margin-top: 15px;
        }
        
        .sales-point-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
        }
        
        .sales-point-item i {
            color: #0D6EFD;
            margin-top: 2px;
            width: 16px;
        }
        
        .working-hours {
            background: #F8F9FA;
            padding: 10px 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 14px;
        }
        
        .working-hours strong {
            color: #212529;
        }
        
        .map-mini {
            height: 150px;
            background: #F8F9FA;
            border-radius: 8px;
            margin-top: 15px;
            border: 1px solid #EEEEEE;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 14px;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .contacts-grid,
            .sales-points-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                padding: 0 20px;
            }
            
            .main-nav {
                display: none;
            }
        }
        
        @media (max-width: 480px) {
            .tabs {
                display: flex;
                flex-direction: column;
            }
            
            .tab {
                text-align: left;
                border-bottom: none;
                border-left: 3px solid transparent;
            }
            
            .tab.active {
                border-left-color: #0D6EFD;
            }
            
            .feedback-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка (унифицированная) -->
    <header class="header">
        <div class="header-content">
            <a href="{{ Auth::check() ? route('home') : url('/') }}" class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </a>
            
            <nav class="main-nav">
                @auth
                    <a href="{{ route('home') }}" 
                       class="nav-link {{ request()->routeIs('home') || request()->is('home') ? 'active' : '' }}">
                        Главная
                    </a>
                    <a href="{{ route('schedule') }}" 
                       class="nav-link {{ request()->routeIs('schedule*') || request()->is('schedule*') ? 'active' : '' }}">
                        Расписание
                    </a>
                    <a href="{{ route('order.create') }}" 
                       class="nav-link {{ request()->routeIs('order*') || request()->is('order*') ? 'active' : '' }}">
                        Купить билет
                    </a>
                    <a href="{{ route('contacts') }}" 
                       class="nav-link {{ request()->routeIs('contacts') || request()->is('contacts*') ? 'active' : '' }}">
                        Контакты
                    </a>
                @else
                    <a href="{{ url('/') }}" 
                       class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                        Главная
                    </a>
                    <a href="{{ route('schedule') }}" 
                       class="nav-link {{ request()->routeIs('schedule*') || request()->is('schedule*') ? 'active' : '' }}">
                        Расписание
                    </a>
                    <a href="{{ route('login') }}" class="nav-link">
                        Купить билет
                    </a>
                    <a href="{{ route('contacts') }}" 
                       class="nav-link {{ request()->routeIs('contacts') || request()->is('contacts*') ? 'active' : '' }}">
                        Контакты
                    </a>
                @endauth
            </nav>
            
            <div class="user-section">
                @auth
                    <!-- Если пользователь авторизован -->
                    <div class="user-profile" id="userProfile">
                        <div class="user-info-wrapper">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->full_name ?? 'П', 0, 2)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ auth()->user()->full_name ?? 'Пользователь' }}</div>
                                <div class="user-email">{{ auth()->user()->email ?? '' }}</div>
                            </div>
                            <i class="fas fa-chevron-down" style="font-size: 12px; color: #666;"></i>
                        </div>
                        
                        <div class="user-dropdown" id="userDropdown">
                            <a href="{{ route('profile.index') }}" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>Личный кабинет</span>
                            </a>
                            
                            <div class="dropdown-divider"></div>
                            
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="dropdown-item logout-btn">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Выйти</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="dropdown-overlay" id="dropdownOverlay"></div>
                    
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
        <h1 class="page-title">Контакты и точки продаж</h1>
        
        <!-- Табы -->
        <div class="tabs">
            <button class="tab active" onclick="showTab('contacts')">Контакты компании</button>
            <button class="tab" onclick="showTab('points')">Точки продаж</button>
            <button class="tab" onclick="showTab('feedback')">Обратная связь</button>
        </div>
        
        <!-- Контент контактов -->
        <div id="contacts-tab" class="tab-content active">
            <div class="contacts-grid">
                <!-- Карточка поддержки -->
                <div class="contact-card">
                    <div class="contact-header">
                        <i class="fas fa-headset contact-icon"></i>
                        <h3 class="contact-title">Служба поддержки</h3>
                    </div>
                    <div class="contact-info">
                        <div class="info-item">
                            <i class="fas fa-phone info-icon"></i>
                            <span class="info-text">+7 (800) 123-45-67</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock info-icon"></i>
                            <span class="info-text">Пн-Вс: 08:00 – 22:00</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope info-icon"></i>
                            <span class="info-text">support@starkindustries.ru</span>
                        </div>
                    </div>
                </div>
                
                <!-- Карточка офиса -->
                <div class="contact-card">
                    <div class="contact-header">
                        <i class="fas fa-building contact-icon"></i>
                        <h3 class="contact-title">Главный офис</h3>
                    </div>
                    <div class="contact-info">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt info-icon"></i>
                            <span class="info-text">г. Красноярск, ул. Ленина, 1</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock info-icon"></i>
                            <span class="info-text">Пн-Пт: 09:00 – 18:00</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-phone info-icon"></i>
                            <span class="info-text">+7 (391) 222-33-44</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Карта -->
            <div class="map-placeholder">
                <i class="fas fa-map map-icon"></i>
                <p class="map-text">Карта расположения офиса</p>
            </div>
        </div>
        
        <!-- Контент точек продаж -->
        <div id="points-tab" class="tab-content">
            <div class="sales-points-grid">
                <!-- Точка продаж 1 -->
                <div class="sales-point-card">
                    <div class="sales-point-header">
                        <div class="sales-point-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3 class="sales-point-title">Торговый центр "Планета"</h3>
                    </div>
                    <div class="sales-point-info">
                        <div class="sales-point-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>г. Красноярск, ул. 9 Мая, 77, 1 этаж</span>
                        </div>
                        <div class="sales-point-item">
                            <i class="fas fa-phone"></i>
                            <span>+7 (391) 255-88-99</span>
                        </div>
                        <div class="working-hours">
                            <strong>Часы работы:</strong><br>
                            Пн-Вс: 10:00 – 22:00
                        </div>
                        <div class="map-mini">
                            Карта расположения точки
                        </div>
                    </div>
                </div>
                
                <!-- Точка продаж 2 -->
                <div class="sales-point-card">
                    <div class="sales-point-header">
                        <div class="sales-point-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <h3 class="sales-point-title">Центральный вокзал</h3>
                    </div>
                    <div class="sales-point-info">
                        <div class="sales-point-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>г. Красноярск, Привокзальная пл., 1</span>
                        </div>
                        <div class="sales-point-item">
                            <i class="fas fa-phone"></i>
                            <span>+7 (391) 266-77-88</span>
                        </div>
                        <div class="working-hours">
                            <strong>Часы работы:</strong><br>
                            Круглосуточно
                        </div>
                        <div class="map-mini">
                            Карта расположения точки
                        </div>
                    </div>
                </div>
                
                <!-- Точка продаж 3 -->
                <div class="sales-point-card">
                    <div class="sales-point-header">
                        <div class="sales-point-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3 class="sales-point-title">ТРЦ "Июнь"</h3>
                    </div>
                    <div class="sales-point-info">
                        <div class="sales-point-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>г. Красноярск, ул. Академика Киренского, 87</span>
                        </div>
                        <div class="sales-point-item">
                            <i class="fas fa-phone"></i>
                            <span>+7 (391) 277-66-55</span>
                        </div>
                        <div class="working-hours">
                            <strong>Часы работы:</strong><br>
                            Пн-Вс: 09:00 – 21:00
                        </div>
                        <div class="map-mini">
                            Карта расположения точки
                        </div>
                    </div>
                </div>
                
                <!-- Точка продаж 4 -->
                <div class="sales-point-card">
                    <div class="sales-point-header">
                        <div class="sales-point-icon">
                            <i class="fas fa-bus"></i>
                        </div>
                        <h3 class="sales-point-title">Автовокзал</h3>
                    </div>
                    <div class="sales-point-info">
                        <div class="sales-point-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>г. Красноярск, ул. Аэровокзальная, 22</span>
                        </div>
                        <div class="sales-point-item">
                            <i class="fas fa-phone"></i>
                            <span>+7 (391) 288-44-33</span>
                        </div>
                        <div class="working-hours">
                            <strong>Часы работы:</strong><br>
                            Пн-Вс: 07:00 – 23:00
                        </div>
                        <div class="map-mini">
                            Карта расположения точки
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Контент обратной связи -->
<div id="feedback-tab" class="tab-content">
    @if(session('success'))
        <div class="alert alert-success" style="display: block;">
            <strong>Спасибо за ваше сообщение!</strong><br>
            Мы получили ваше обращение и ответим вам в ближайшее время.
            @if(session('feedback_id'))
                <br><small>Номер обращения: #{{ session('feedback_id') }}</small>
            @endif
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-error" style="display: block;">
            <strong>Произошла ошибка!</strong><br>
            {{ session('error') }}
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-error" style="display: block;">
            <strong>Исправьте следующие ошибки:</strong><br>
            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="feedback-form">
        <form method="POST" action="{{ route('feedback.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Ваше имя *</label>
                <input type="text" 
                       class="form-control" 
                       id="name" 
                       name="name"
                       value="{{ old('name', auth()->user()->full_name ?? '') }}"
                       required>
                @error('name')
                    <small style="color: #dc3545; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email">Email для ответа *</label>
                <input type="email" 
                       class="form-control" 
                       id="email" 
                       name="email"
                       value="{{ old('email', auth()->user()->email ?? '') }}"
                       required>
                @error('email')
                    <small style="color: #dc3545; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="subject">Тема сообщения *</label>
                <select class="form-control" id="subject" name="subject" required>
                    <option value="">Выберите тему</option>
                    <option value="technical" {{ old('subject') == 'technical' ? 'selected' : '' }}>Техническая проблема</option>
                    <option value="payment" {{ old('subject') == 'payment' ? 'selected' : '' }}>Вопрос по оплате</option>
                    <option value="schedule" {{ old('subject') == 'schedule' ? 'selected' : '' }}>Расписание и маршруты</option>
                    <option value="suggestion" {{ old('subject') == 'suggestion' ? 'selected' : '' }}>Предложение по улучшению</option>
                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Другое</option>
                </select>
                @error('subject')
                    <small style="color: #dc3545; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="message">Сообщение *</label>
                <textarea class="form-control" 
                          id="message" 
                          name="message" 
                          placeholder="Опишите вашу проблему или вопрос подробно..."
                          required>{{ old('message') }}</textarea>
                @error('message')
                    <small style="color: #dc3545; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="phone">Телефон (необязательно)</label>
                <input type="tel" 
                       class="form-control" 
                       id="phone" 
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="+7 (XXX) XXX-XX-XX">
                @error('phone')
                    <small style="color: #dc3545; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>
            
            <button type="submit" class="btn-primary">
                Отправить сообщение
            </button>
        </form>
    </div>
</div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© 2025 Stark Industries. Контактная информация.</p>
    </footer>

    <script>
    function showTab(tabId) {
        // Скрываем все табы
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Убираем активный класс у всех кнопок
        document.querySelectorAll('.tab').forEach(button => {
            button.classList.remove('active');
        });
        
        // Показываем выбранный таб
        document.getElementById(tabId + '-tab').classList.add('active');
        
        // Делаем кнопку активной
        event.currentTarget.classList.add('active');
    }
    
    // Управление выпадающим меню пользователя
    document.addEventListener('DOMContentLoaded', function() {
        const userProfile = document.getElementById('userProfile');
        const userDropdown = document.getElementById('userDropdown');
        const dropdownOverlay = document.getElementById('dropdownOverlay');
        
        if (userProfile) {
            function toggleDropdown() {
                userDropdown.classList.toggle('active');
                dropdownOverlay.classList.toggle('active');
            }
            
            userProfile.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleDropdown();
            });
            
            dropdownOverlay.addEventListener('click', function() {
                toggleDropdown();
            });
            
            document.addEventListener('click', function(e) {
                if (!userProfile.contains(e.target) && userDropdown.classList.contains('active')) {
                    toggleDropdown();
                }
            });
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && userDropdown.classList.contains('active')) {
                    toggleDropdown();
                }
            });
        }
        
        // Маска для телефона
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 0) {
                    // Российский формат телефона
                    if (value.startsWith('7') || value.startsWith('8')) {
                        value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4, 7) + '-' + value.substring(7, 9) + '-' + value.substring(9, 11);
                    } else {
                        value = '+7 (' + value.substring(0, 3) + ') ' + value.substring(3, 6) + '-' + value.substring(6, 8) + '-' + value.substring(8, 10);
                    }
                }
                e.target.value = value.substring(0, 18);
            });
        }
    });
</script>
</body>
</html>