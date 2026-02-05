<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stark Industries | Билеты на автобусы</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Стили из вашего файла главной страницы */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        
        .nav-links {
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
        
        /* Основной контент */
        .main-content {
            padding-top: 117px;
            max-width: 1440px;
            margin: 0 auto;
        }
        
        /* Герой-секция */
        .hero-section {
            width: 960px;
            height: 334.28px;
            background: white;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            margin: 0 auto;
            text-align: center;
            padding-top: 60px;
        }
        
        .hero-title {
            color: #212529;
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            color: #666666;
            font-size: 17.6px;
            line-height: 28.16px;
            margin-bottom: 40px;
        }
        
        .search-button {
            width: 185.25px;
            height: 53px;
            background: #0D6EFD;
            border-radius: 10px;
            border: none;
            color: white;
            font-size: 17.6px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .search-button:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
        }
        
        /* Карточки фич */
        .features-grid {
            width: 1000px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(5, 222px);
            gap: 24px;
        }
        
        .feature-card {
            width: 222px;
            height: 182px;
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            outline: 1px #EEEEEE solid;
            outline-offset: -1px;
            text-align: center;
            padding: 31px 20px;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            outline-color: #0D6EFD;
        }
        
        .feature-icon {
            color: #0D6EFD;
            font-size: 40px;
            margin-bottom: 16px;
        }
        
        .feature-title {
            color: #212529;
            font-size: 18.7px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .feature-description {
            color: #666666;
            font-size: 15.2px;
            line-height: 1.4;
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
            font-size: 16px;
            margin-bottom: 8px;
        }
        
        .footer-contact {
            color: #666666;
            font-size: 14.4px;
        }
        
        /* Адаптивность */
        @media (max-width: 1200px) {
            .features-grid {
                grid-template-columns: repeat(3, 222px);
                justify-content: center;
                width: auto;
            }
            
            .hero-section {
                width: 90%;
            }
        }
        
        @media (max-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(2, 222px);
            }
            
            .header-content {
                padding: 0 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .user-section {
                gap: 10px;
            }
            
            .user-name, .user-email {
                display: none;
            }
        }
        
        @media (max-width: 480px) {
            .features-grid {
                grid-template-columns: 1fr;
                padding: 0 20px;
            }
            
            .feature-card {
                width: 100%;
                height: auto;
                min-height: 160px;
            }
            
            .hero-title {
                font-size: 32px;
                padding: 0 20px;
            }
            
            .hero-subtitle {
                font-size: 16px;
                line-height: 1.5;
                padding: 0 20px;
            }
            
            .hero-section {
                height: auto;
                padding: 40px 20px;
            }
            
            .logo-blue,
            .logo-dark {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="header-content">
            <!-- ВСЕГДА ведем на главную для гостей -->
            <a href="{{ url('/') }}" class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </a>
            
            <nav class="nav-links">
                <!-- Гость на welcome.blade.php, авторизованный на home.blade.php -->
                @auth
                    <!-- Авторизованный пользователь -->
                    <a href="{{ route('home') }}" class="nav-link active">Главная</a>
                    <a href="{{ route('schedule') }}" class="nav-link">Расписание</a>
                    <a href="{{ route('order.create') }}" class="nav-link">Купить билет</a>
                    <a href="{{ route('contacts') }}" class="nav-link">Контакты</a>
                @else
                    <!-- Гость -->
                    <a href="{{ url('/') }}" class="nav-link active">Главная</a>
                    <a href="{{ route('login') }}" class="nav-link">Расписание</a>
                    <a href="{{ route('login') }}" class="nav-link">Купить билет</a>
                    <a href="{{ route('login') }}" class="nav-link">Контакты</a>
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
        <!-- Герой-секция -->
        <section class="hero-section">
            <h1 class="hero-title">Билеты на автобусы по всей России</h1>
            <p class="hero-subtitle">
                Простой и быстрый способ купить электронные билеты на<br>
                междугородние и пригородные рейсы. Без очередей, с гарантией места.
            </p>
            
            @auth
                <!-- Если пользователь авторизован -->
                <a href="{{ route('schedule') }}" class="search-button">
                    <i class="fas fa-search"></i> Найти рейс
                </a>
            @else
                <!-- Если пользователь НЕ авторизован -->
                <a href="{{ route('login') }}" class="search-button">
                    <i class="fas fa-search"></i> Найти рейс
                </a>
            @endauth
        </section>

        <!-- Карточки фич -->
        <div class="features-grid">
            @auth
                <!-- Если пользователь авторизован -->
                <a href="{{ route('profile.index') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-user-circle"></i></div>
                    <h3 class="feature-title">Личный кабинет</h3>
                    <p class="feature-description">Управление заказами, профиль, уведомления</p>
                </a>
                
                <a href="{{ route('schedule') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h3 class="feature-title">Расписание</h3>
                    <p class="feature-description">Актуальное расписание всех рейсов</p>
                </a>
                
                <a href="{{ route('order.create') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-ticket-alt"></i></div>
                    <h3 class="feature-title">Купить билет</h3>
                    <p class="feature-description">Быстрый поиск и бронирование</p>
                </a>
                
                <a href="{{ route('contacts') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-store"></i></div>
                    <h3 class="feature-title">Точки продаж</h3>
                    <p class="feature-description">Адреса и контакты касс</p>
                </a>
                
                <a href="{{ route('contacts') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-phone-alt"></i></div>
                    <h3 class="feature-title">Контакты</h3>
                    <p class="feature-description">Служба поддержки, обратная связь</p>
                </a>
            @else
                <!-- Если пользователь НЕ авторизован -->
                <a href="{{ route('login') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-user-circle"></i></div>
                    <h3 class="feature-title">Личный кабинет</h3>
                    <p class="feature-description">Управление заказами, профиль, уведомления</p>
                </a>
                
                <a href="{{ route('login') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h3 class="feature-title">Расписание</h3>
                    <p class="feature-description">Актуальное расписание всех рейсов</p>
                </a>
                
                <a href="{{ route('login') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-ticket-alt"></i></div>
                    <h3 class="feature-title">Купить билет</h3>
                    <p class="feature-description">Быстрый поиск и бронирование</p>
                </a>
                
                <a href="{{ route('login') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-store"></i></div>
                    <h3 class="feature-title">Точки продаж</h3>
                    <p class="feature-description">Адреса и контакты касс</p>
                </a>
                
                <a href="{{ route('login') }}" class="feature-card">
                    <div class="feature-icon"><i class="fas fa-phone-alt"></i></div>
                    <h3 class="feature-title">Контакты</h3>
                    <p class="feature-description">Служба поддержки, обратная связь</p>
                </a>
            @endauth
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Продажа электронных билетов.</p>
        <p class="footer-contact">+7 (918) 048-40-43 | support@starkindustries.ru</p>
    </footer>

    <script>
        // Анимация при загрузке
        document.addEventListener('DOMContentLoaded', function() {
            // Анимация появления элементов
            const heroSection = document.querySelector('.hero-section');
            const featureCards = document.querySelectorAll('.feature-card');
            
            heroSection.style.opacity = '0';
            heroSection.style.transform = 'translateY(20px)';
            
            featureCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
            });
            
            // Появление герой-секции
            setTimeout(() => {
                heroSection.style.transition = 'opacity 0.6s, transform 0.6s';
                heroSection.style.opacity = '1';
                heroSection.style.transform = 'translateY(0)';
            }, 100);
            
            // Появление карточек с задержкой
            featureCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.transition = 'opacity 0.6s, transform 0.6s';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 300 + (index * 100));
            });
        });
    </script>
</body>
</html>