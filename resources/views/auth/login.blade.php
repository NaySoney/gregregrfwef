<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в личный кабинет | Stark Industries</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Общие стили */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }
        
        body {
            background: linear-gradient(0deg, #F8F9FA 0%, #F8F9FA 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Шапка */
        .header {
            width: 100%;
            height: 77px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .header-content {
            max-width: 1440px;
            margin: 0 auto;
            padding: 15px 40px;
            height: 100%;
            display: flex;
            align-items: center;
        }
        
        .logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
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
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }
        
        /* Карточка входа */
        .login-card {
            width: 440px;
            background: white;
            box-shadow: 0px 12px 40px rgba(0, 0, 0, 0.08);
            border-radius: 24px;
            overflow: hidden;
        }
        
        .card-header {
            padding: 48px 40px 0;
        }
        
        .login-title {
            color: #212529;
            font-size: 28.8px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 12px;
        }
        
        .login-subtitle {
            color: #666666;
            font-size: 15px;
            text-align: center;
            margin-bottom: 32px;
        }
        
        /* Форма */
        .form-container {
            padding: 0 40px 20px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            color: #212529;
            font-size: 15.2px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 48px 16px 48px;
            background: #FDFDFD;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            font-size: 15.3px;
            color: #757575;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #0D6EFD;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6C757D;
            font-size: 17.6px;
        }
        
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6C757D;
            font-size: 17.6px;
            cursor: pointer;
        }
        
        /* Опции */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .checkbox {
            width: 18px;
            height: 18px;
            background: white;
            border-radius: 2.5px;
            border: 1px solid #767676;
            cursor: pointer;
        }
        
        .checkbox-label {
            color: #495057;
            font-size: 13.6px;
            cursor: pointer;
        }
        
        .forgot-link {
            color: #0D6EFD;
            font-size: 13.7px;
            font-weight: 500;
            text-decoration: none;
        }
        
        /* Кнопка входа */
        .login-button {
            width: 100%;
            padding: 18px;
            background: #0D6EFD;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 17.6px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0px;
        }
        
        .login-button i {
            margin-right: 8px;
        }
        
        /* Регистрация */
        .register-section {
            padding: 24px 40px 48px;
            border-top: 1px solid #E9ECEF;
            text-align: center;
        }
        
        .register-text {
            color: #666666;
            font-size: 15.6px;
            display: inline;
        }
        
        .register-link {
            color: #0D6EFD;
            font-size: 15.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline;
        }
        
        /* Футер */
        .footer {
            width: 100%;
            padding: 24px;
            border-top: 1px solid #E9ECEF;
        }
        
        .footer-text {
            color: #666666;
            font-size: 13.5px;
            text-align: center;
            margin-bottom: 8px;
        }
        
        .footer-contact {
            color: #666666;
            font-size: 13.2px;
            text-align: center;
        }
        
        .footer-contact span {
            color: #0D6EFD;
            text-decoration: underline;
        }
        
        /* Адаптивность */
        @media (max-width: 480px) {
            .login-card {
                width: 100%;
            }
            
            .card-header,
            .form-container,
            .register-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </div>
        </div>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <div class="login-card">
            <div class="card-header">
                <h1 class="login-title">Вход в личный кабинет</h1>
                <p class="login-subtitle">Введите данные для доступа к покупке билетов</p>
            </div>
            
            <div class="form-container">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Логин -->
                    <div class="form-group">
                        <label class="form-label">Логин или Email</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="login" class="form-input" placeholder="ivan.petrov или ivan@mail.ru" value="{{ old('login') }}" required>
                        </div>
                    </div>
                    
                    <!-- Пароль -->
                    <div class="form-group">
                        <label class="form-label">Пароль</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" class="form-input" placeholder="Введите пароль" id="password" required>
                            <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
                        </div>
                    </div>
                    
                    <!-- Опции -->
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember" style="display: none;">
                            <div class="checkbox" onclick="toggleCheckbox()"></div>
                            <span class="checkbox-label" onclick="toggleCheckbox()">Запомнить меня</span>
                        </div>
                        <a href="{{ route('register') }}" class="forgot-link">Забыли пароль?</a>
                    </div>
                    
                    <!-- Кнопка входа -->
                    <button type="submit" class="login-button">
                        <i class="fas fa-sign-in-alt"></i> Войти
                    </button>
                </form>
            </div>
            
            <!-- Регистрация -->
            <div class="register-section">
                <span class="register-text">Нет аккаунта? </span>
                <a href="{{ route('register') }}" class="register-link">Зарегистрироваться</a>
            </div>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© 2025 Stark Industries. Все права защищены.</p>
        <p class="footer-contact">Техническая поддержка: <span>+7 (918) 048-40-43</span></p>
    </footer>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.toggle-password');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        function toggleCheckbox() {
            const checkbox = document.getElementById('remember');
            const checkboxDiv = document.querySelector('.checkbox');
            
            checkbox.checked = !checkbox.checked;
            
            if (checkbox.checked) {
                checkboxDiv.style.background = '#0D6EFD';
                checkboxDiv.style.borderColor = '#0D6EFD';
                checkboxDiv.innerHTML = '✓';
                checkboxDiv.style.color = 'white';
                checkboxDiv.style.display = 'flex';
                checkboxDiv.style.alignItems = 'center';
                checkboxDiv.style.justifyContent = 'center';
                checkboxDiv.style.fontSize = '12px';
            } else {
                checkboxDiv.style.background = 'white';
                checkboxDiv.style.borderColor = '#767676';
                checkboxDiv.innerHTML = '';
            }
        }
    </script>
</body>
</html>