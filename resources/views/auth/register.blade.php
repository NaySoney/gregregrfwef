<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Stark Industries</title>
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
        
        /* Шапка с ссылкой на главную */
        .header {
            width: 100%;
            padding: 20px 40px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .header a {
            text-decoration: none;
        }
        
        .logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
            cursor: pointer;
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
        
        /* Основной контент */
        .main-content {
            padding: 40px 0 126px;
        }
        
        /* Карточка регистрации */
        .register-card {
            max-width: 440px;
            margin: 0 auto;
            background: white;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            padding: 40px;
        }
        
        .register-title {
            color: #212529;
            font-size: 30.6px;
            font-weight: 700;
            line-height: 36.83px;
            margin-bottom: 10px;
        }
        
        .register-subtitle {
            color: #666666;
            font-size: 14.9px;
            margin-bottom: 20px;
        }
        
        /* Форма */
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            color: #000000;
            font-size: 15.6px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px;
            background: white;
            border: 1px solid #CCCCCC;
            border-radius: 10px;
            font-size: 15px;
            color: #333;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #0D6EFD;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.1);
        }
        
        .form-hint {
            color: #666666;
            font-size: 13.2px;
            margin-top: 4px;
            display: block;
        }
        
        .form-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 4px;
            display: block;
        }
        
        /* Кнопка регистрации */
        .register-button {
            width: 100%;
            padding: 16px;
            background: #0D6EFD;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16.9px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 16px;
            transition: all 0.3s;
        }
        
        .register-button:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        
        .register-button:active {
            transform: translateY(0);
        }
        
        /* Вход */
        .login-section {
            padding-top: 20px;
            text-align: center;
        }
        
        .login-text {
            color: #666666;
            font-size: 15.1px;
            display: inline;
        }
        
        .login-link {
            color: #0D6EFD;
            font-size: 15.1px;
            font-weight: 700;
            text-decoration: none;
            display: inline;
            transition: all 0.3s;
        }
        
        .login-link:hover {
            text-decoration: underline;
        }
        
        /* Футер */
        .footer {
            width: 100%;
            padding: 30px;
            border-top: 1px solid #EEEEEE;
        }
        
        .footer-text {
            color: #666666;
            font-size: 14.9px;
            text-align: center;
        }
        
        /* Сообщения об ошибках/успехе */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        /* Адаптивность */
        @media (max-width: 480px) {
            .register-card {
                margin: 0 20px;
                padding: 30px 20px;
            }
            
            .header {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <a href="{{ url('/') }}">
            <div class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </div>
        </a>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <div class="register-card">
            <h1 class="register-title">Регистрация</h1>
            <p class="register-subtitle">Создайте аккаунт для покупки билетов</p>
            
            <!-- Сообщения об ошибках -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <!-- Форма регистрации -->
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Логин -->
                <div class="form-group">
                    <label class="form-label">Логин</label>
                    <input type="text" name="login" class="form-input" placeholder="Придумайте уникальный логин" value="{{ old('login') }}" required>
                    <span class="form-hint">Только латинские буквы и цифры</span>
                    @error('login')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Пароль -->
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-input" placeholder="Минимум 6 символов" required>
                    <span class="form-hint">Не менее 6 символов</span>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Подтверждение пароля -->
                <div class="form-group">
                    <label class="form-label">Подтвердите пароль</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Повторите пароль" required>
                </div>
                
                <!-- ФИО -->
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="name" class="form-input" placeholder="Иванов Иван Иванович" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Телефон -->
                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" name="phone" class="form-input" placeholder="+7 (999) 123-45-67" value="{{ old('phone') }}" required>
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="example@mail.ru" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Кнопка регистрации -->
                <button type="submit" class="register-button">
                    Зарегистрироваться
                </button>
            </form>
            
            <!-- Вход -->
            <div class="login-section">
                <span class="login-text">Уже есть аккаунт? </span>
                <a href="{{ route('login') }}" class="login-link">Войти</a>
            </div>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Регистрация данных защищена.</p>
    </footer>

    <script>
        // Маска для телефона
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.querySelector('input[name="phone"]');
            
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
            
            // Валидация формы
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                let valid = true;
                
                // Проверка логина
                const login = document.querySelector('input[name="login"]');
                if (!/^[a-zA-Z0-9]+$/.test(login.value)) {
                    if (!document.querySelector('.login-error')) {
                        const error = document.createElement('span');
                        error.className = 'form-error login-error';
                        error.textContent = 'Логин должен содержать только латинские буквы и цифры';
                        login.parentNode.appendChild(error);
                    }
                    valid = false;
                }
                
                // Проверка пароля
                const password = document.querySelector('input[name="password"]');
                if (password.value.length < 6) {
                    if (!document.querySelector('.password-error')) {
                        const error = document.createElement('span');
                        error.className = 'form-error password-error';
                        error.textContent = 'Пароль должен быть не менее 6 символов';
                        password.parentNode.appendChild(error);
                    }
                    valid = false;
                }
                
                if (!valid) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>