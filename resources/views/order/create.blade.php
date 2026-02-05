<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа | Stark Industries</title>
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
            margin-bottom: 20px;
            text-align: center;
        }
        
        .page-subtitle {
            color: #666666;
            font-size: 16px;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .order-container {
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
        }
        
        .route-info-box {
            background: #E7F1FF;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .route-info-title {
            color: #0D6EFD;
            font-size: 18.7px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .section-title {
            color: #333333;
            font-size: 18.7px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #EEEEEE;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 992px) {
            .form-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            color: #333333;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .form-label .required {
            color: #DC3545;
        }
        
        .form-input {
            width: 100%;
            height: 44px;
            background: white;
            border: 1px solid #CCCCCC;
            border-radius: 8px;
            padding: 0 13px;
            font-size: 16px;
            color: #000000;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #0D6EFD;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.1);
        }
        
        select.form-input {
            padding: 0 10px;
        }
        
        .passenger-section {
            background: #F8F9FA;
            border-radius: 10px;
            border: 1px solid #EEEEEE;
            padding: 21px;
            margin-bottom: 20px;
        }
        
        .add-passenger-btn {
            width: 100%;
            height: 43px;
            background: white;
            border: 2px solid #0D6EFD;
            border-radius: 8px;
            color: #0D6EFD;
            font-size: 13.3px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 30px;
            transition: all 0.3s;
        }
        
        .add-passenger-btn:hover {
            background: #F0F7FF;
        }
        
        .submit-btn {
            width: 100%;
            height: 53px;
            background: #0D6EFD;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 17.6px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #0b5ed7;
        }
        
        .footer {
            width: 100%;
            padding: 30px;
            border-top: 1px solid #EEEEEE;
            text-align: center;
        }
        
        .footer-text {
            color: #666666;
            font-size: 16px;
        }
        
        .error {
            color: #DC3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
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
        
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .delete-btn:hover {
            background: #c82333;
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
        <h1 class="page-title">Оформление заказа</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-error">
                <strong>Ошибки:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if(isset($selectedRoute) && $selectedRoute)
            <p class="page-subtitle">
                Рейс: {{ $selectedRoute['from'] }} → 
                {{ $selectedRoute['to'] }}, 
                {{ $selectedRoute['departure']->format('d.m.Y H:i') }}
            </p>
            
            <div class="order-container">
                <form method="POST" action="{{ route('order.store') }}" id="orderForm">
                    @csrf
                    <input type="hidden" name="route_id" value="{{ $selectedRoute['id'] }}">
                    
                    <!-- Информация о рейсе -->
                    <div class="route-info-box">
                        <div class="route-info-title">Информация о рейсе</div>
                        <div>
                            <strong>Маршрут:</strong> {{ $selectedRoute['from'] }} → {{ $selectedRoute['to'] }}<br>
                            <strong>Отправление:</strong> {{ $selectedRoute['departure']->format('d.m.Y, H:i') }}<br>
                            <strong>Прибытие:</strong> {{ $selectedRoute['arrival']->format('H:i') }}<br>
                            <strong>Автобус:</strong> {{ $selectedRoute['seats'] }} мест, {{ $selectedRoute['comfort'] }}
                        </div>
                    </div>
                    
                    <!-- Покупатель -->
                    <div class="section-title">Покупатель</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">ФИО <span class="required">*</span></label>
                            <input type="text" 
                                   name="buyer_name" 
                                   class="form-input" 
                                   value="{{ auth()->check() ? auth()->user()->full_name : old('buyer_name') }}" 
                                   required>
                            @error('buyer_name')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Телефон <span class="required">*</span></label>
                            <input type="tel" 
                                   name="buyer_phone" 
                                   class="form-input" 
                                   value="{{ auth()->check() ? auth()->user()->phone : old('buyer_phone') }}" 
                                   required>
                            @error('buyer_phone')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email <span class="required">*</span></label>
                            <input type="email" 
                                   name="buyer_email" 
                                   class="form-input" 
                                   value="{{ auth()->check() ? auth()->user()->email : old('buyer_email') }}" 
                                   required>
                            @error('buyer_email')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Пассажиры -->
                    <div class="section-title">Пассажиры</div>
                    <div id="passengers-container">
                        <div class="passenger-section" id="passenger-0">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">ФИО пассажира <span class="required">*</span></label>
                                    <input type="text" 
                                           name="passengers[0][name]" 
                                           class="form-input" 
                                           value="{{ old('passengers.0.name', auth()->check() ? auth()->user()->full_name : '') }}" 
                                           required>
                                    @error('passengers.0.name')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Паспорт <span class="required">*</span></label>
                                    <input type="text" 
                                           name="passengers[0][passport]" 
                                           class="form-input" 
                                           placeholder="4510 123456" 
                                           value="{{ old('passengers.0.passport') }}" 
                                           required>
                                    @error('passengers.0.passport')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Место <span class="required">*</span></label>
                                    <select name="passengers[0][seat]" class="form-input" required>
                                        <option value="">Выберите место</option>
                                        @for($i = 1; $i <= $selectedRoute['seats']; $i++)
                                            <option value="{{ $i }}" {{ old('passengers.0.seat') == $i ? 'selected' : '' }}>
                                                Место {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('passengers.0.seat')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Тариф <span class="required">*</span></label>
                                    <select name="passengers[0][tariff]" class="form-input" required>
                                        <option value="adult" {{ old('passengers.0.tariff', 'adult') == 'adult' ? 'selected' : '' }}>
                                            Полный ({{ $selectedRoute['price_adult'] }} ₽)
                                        </option>
                                        <option value="child" {{ old('passengers.0.tariff') == 'child' ? 'selected' : '' }}>
                                            Детский ({{ $selectedRoute['price_child'] }} ₽)
                                        </option>
                                        <option value="student" {{ old('passengers.0.tariff') == 'student' ? 'selected' : '' }}>
                                            Студенческий ({{ round($selectedRoute['price_adult'] * 0.8) }} ₽)
                                        </option>
                                        <option value="pensioner" {{ old('passengers.0.tariff') == 'pensioner' ? 'selected' : '' }}>
                                            Пенсионный ({{ round($selectedRoute['price_adult'] * 0.7) }} ₽)
                                        </option>
                                    </select>
                                    @error('passengers.0.tariff')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="add-passenger-btn" onclick="addPassenger()">
                        <i class="fas fa-plus"></i> Добавить пассажира
                    </button>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-arrow-right"></i> Перейти к оплате
                    </button>
                </form>
            </div>
        @else
            <div class="order-container">
                <p style="color: #666; text-align: center; padding: 40px;">
                    Рейс не найден. Пожалуйста, выберите рейс из расписания.
                </p>
                <a href="{{ route('order.select-route') }}" class="submit-btn" style="text-align: center; display: block; text-decoration: none;">
                    Перейти к выбору рейса
                </a>
            </div>
        @endif
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Все права защищены.</p>
    </footer>

    <script>
    let passengerCount = 1;
    
    function addPassenger() {
        const container = document.getElementById('passengers-container');
        const newPassenger = document.createElement('div');
        newPassenger.className = 'passenger-section';
        newPassenger.id = `passenger-${passengerCount}`;
        
        newPassenger.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div class="form-label">Пассажир ${passengerCount + 1}</div>
                <button type="button" onclick="removePassenger(${passengerCount})" class="delete-btn">
                    <i class="fas fa-trash"></i> Удалить
                </button>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">ФИО пассажира <span class="required">*</span></label>
                    <input type="text" 
                           name="passengers[${passengerCount}][name]" 
                           class="form-input" 
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Паспорт <span class="required">*</span></label>
                    <input type="text" 
                           name="passengers[${passengerCount}][passport]" 
                           class="form-input" 
                           placeholder="4510 123456" 
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Место <span class="required">*</span></label>
                    <select name="passengers[${passengerCount}][seat]" class="form-input" required>
                        <option value="">Выберите место</option>
                        @for($i = 1; $i <= $selectedRoute['seats']; $i++)
                            <option value="{{ $i }}">Место {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Тариф <span class="required">*</span></label>
                    <select name="passengers[${passengerCount}][tariff]" class="form-input" required>
                        <option value="adult">Полный ({{ $selectedRoute['price_adult'] }} ₽)</option>
                        <option value="child">Детский ({{ $selectedRoute['price_child'] }} ₽)</option>
                        <option value="student">Студенческий ({{ round($selectedRoute['price_adult'] * 0.8) }} ₽)</option>
                        <option value="pensioner">Пенсионный ({{ round($selectedRoute['price_adult'] * 0.7) }} ₽)</option>
                    </select>
                </div>
            </div>
        `;
        
        container.appendChild(newPassenger);
        passengerCount++;
    }
    
    function removePassenger(index) {
        const passenger = document.getElementById(`passenger-${index}`);
        if (passenger) {
            passenger.remove();
            // Обновляем индексы оставшихся пассажиров
            const passengers = document.querySelectorAll('.passenger-section');
            passengerCount = passengers.length;
            
            passengers.forEach((passenger, i) => {
                passenger.id = `passenger-${i}`;
                // Обновляем заголовок
                const title = passenger.querySelector('.form-label');
                if (title) {
                    title.textContent = i === 0 ? 'ФИО пассажира *' : `Пассажир ${i + 1}`;
                }
                // Обновляем name атрибуты
                const inputs = passenger.querySelectorAll('[name^="passengers["]');
                inputs.forEach(input => {
                    const name = input.getAttribute('name');
                    const newName = name.replace(/passengers\[\d+\]/, `passengers[${i}]`);
                    input.setAttribute('name', newName);
                });
            });
        }
    }
    
    // Маска для телефона
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.querySelector('input[name="buyer_phone"]');
        
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                if (value.startsWith('7') || value.startsWith('8')) {
                    value = '+7' + value.substring(1);
                } else if (value.startsWith('9')) {
                    value = '+7' + value;
                }
                
                // Форматирование
                if (value.length > 2) {
                    value = value.substring(0, 2) + ' (' + value.substring(2);
                }
                if (value.length > 7) {
                    value = value.substring(0, 7) + ') ' + value.substring(7);
                }
                if (value.length > 12) {
                    value = value.substring(0, 12) + '-' + value.substring(12);
                }
                if (value.length > 15) {
                    value = value.substring(0, 15) + '-' + value.substring(15);
                }
                
                e.target.value = value;
            });
        }
        
        // Маска для паспорта
        const passportInputs = document.querySelectorAll('input[name*="passport"]');
        passportInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                if (value.length > 4) {
                    value = value.substring(0, 4) + ' ' + value.substring(4);
                }
                e.target.value = value;
            });
        });
    });
    </script>
</body>
</html>