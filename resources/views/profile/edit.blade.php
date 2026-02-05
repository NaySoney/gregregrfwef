<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование профиля | Stark Industries</title>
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
        
        /* Шапка */
        .header {
            width: 100%;
            padding: 20px 40px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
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
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        /* Карточка формы */
        .form-card {
            background: white;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            padding: 40px;
        }
        
        .form-title {
            color: #212529;
            font-size: 31px;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        
        /* Форма */
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            color: #333333;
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
        
        /* Кнопки */
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 14px 24px;
            border-radius: 10px;
            font-size: 15.1px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            flex: 1;
        }
        
        .btn-primary {
            background: #0D6EFD;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0b5ed7;
        }
        
        .btn-secondary {
            background: white;
            color: #0D6EFD;
            border: 2px solid #0D6EFD;
        }
        
        .btn-secondary:hover {
            background: #F0F7FF;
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
        
        /* Футер */
        .footer {
            width: 100%;
            padding: 30px;
            border-top: 1px solid #EEEEEE;
            margin-top: 40px;
        }
        
        .footer-text {
            color: #666666;
            font-size: 14.9px;
            text-align: center;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .form-card {
                padding: 30px 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <a href="{{ route('home') }}" style="text-decoration: none;">
            <div class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </div>
        </a>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <div class="form-card">
            <h1 class="form-title">Редактирование профиля</h1>
            
            <!-- Сообщения об ошибках/успехе -->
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
            
            <!-- Форма -->
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                
                <!-- ФИО -->
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" 
                           name="full_name" 
                           class="form-input" 
                           value="{{ old('full_name', $user->full_name ?? 'Иванов Иван Иванович') }}" 
                           required>
                    @error('full_name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Телефон -->
                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" 
                           name="phone" 
                           class="form-input" 
                           value="{{ old('phone', $user->phone ?? '+7 (999) 123-45-67') }}" 
                           required>
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" 
                           name="email" 
                           class="form-input" 
                           value="{{ old('email', $user->email ?? 'ivan@example.com') }}" 
                           required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Паспорт -->
                <div class="form-group">
                    <label class="form-label">Паспорт</label>
                    <input type="text" 
                           name="passport_number" 
                           class="form-input" 
                           value="{{ old('passport_number', $user->passport_number ?? '4510 123456') }}"
                           placeholder="Серия и номер">
                    <span class="form-hint">Пример: 4510 123456</span>
                    @error('passport_number')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Кнопки -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    
                    <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
            </form>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© 2025 Stark Industries. Редактирование профиля.</p>
    </footer>

    <script>
        // Маска для телефона
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.querySelector('input[name="phone"]');
            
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
            const passportInput = document.querySelector('input[name="passport_number"]');
            
            if (passportInput) {
                passportInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    
                    if (value.length > 4) {
                        value = value.substring(0, 4) + ' ' + value.substring(4, 10);
                    }
                    
                    e.target.value = value;
                });
            }
        });
    </script>
</body>
</html>