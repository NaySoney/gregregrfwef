<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оплата заказа | Stark Industries</title>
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
            padding: 20px 40px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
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
        
        /* Основной контент */
        .main-content {
            padding: 40px 0;
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Шаги */
        .order-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin-bottom: 40px;
        }
        
        .order-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #DDDDDD;
            z-index: 1;
        }
        
        .step {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .step-number {
            width: 32px;
            height: 32px;
            background: #0D6EFD;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            border: 2px solid #0D6EFD;
            font-weight: 700;
        }
        
        .step.completed .step-number {
            background: #0D6EFD;
        }
        
        .step.active .step-number {
            background: #0D6EFD;
        }
        
        .step.pending .step-number {
            background: white;
            color: #666666;
            border-color: #DDDDDD;
        }
        
        .step-label {
            color: #666666;
            font-size: 13.3px;
        }
        
        .step.active .step-label {
            color: #0D6EFD;
            font-weight: 700;
        }
        
        /* Карточка оплаты */
        .payment-card {
            background: white;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            padding: 40px;
        }
        
        .payment-title {
            color: #333333;
            font-size: 31px;
            font-weight: 700;
            margin-bottom: 21px;
        }
        
        .payment-subtitle {
            color: #666666;
            font-size: 15.1px;
            margin-bottom: 24px;
        }
        
        /* Сумма заказа */
        .order-summary {
            background: #F8F9FA;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 40px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #DDDDDD;
        }
        
        .summary-item:last-child {
            border-bottom: none;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 20px 0;
            border-top: 1px solid #DDDDDD;
            margin-top: 12px;
        }
        
        .total-label {
            color: #212529;
            font-size: 23.4px;
            font-weight: 700;
        }
        
        .total-amount {
            color: #212529;
            font-size: 19.7px;
            font-weight: 700;
        }
        
        /* Способы оплаты */
        .payment-methods {
            margin-bottom: 40px;
        }
        
        .methods-title {
            color: #333333;
            font-size: 23.8px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .method-option {
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #DDDDDD;
            display: flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            margin-bottom: 16px;
            transition: all 0.3s;
        }
        
        .method-option.selected {
            border-color: #0D6EFD;
            background: #F0F7FF;
        }
        
        .method-icon {
            font-size: 32px;
            color: #666666;
        }
        
        .method-info h4 {
            color: #333333;
            font-size: 18.1px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .method-info p {
            color: #666666;
            font-size: 13.8px;
        }
        
        /* Форма карты */
        .card-form {
            margin-top: 20px;
            padding: 20px;
            background: #F8F9FA;
            border-radius: 12px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            color: #333333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #0D6EFD;
        }
        
        /* Кнопка оплаты */
        .payment-button {
            width: 100%;
            padding: 18px;
            background: #0D6EFD;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 17.7px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 10px;
            transition: background 0.3s;
        }
        
        .payment-button:hover {
            background: #0b5ed7;
        }
        
        .payment-button:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        
        .payment-note {
            color: #666666;
            font-size: 13.6px;
            text-align: center;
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
            .payment-card {
                margin: 0 20px;
                padding: 30px 20px;
            }
            
            .order-steps {
                flex-wrap: wrap;
                gap: 20px;
            }
            
            .order-steps::before {
                display: none;
            }
            
            .step {
                flex: 1;
                min-width: 100px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        /* Сообщения */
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
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-blue">Stark</span>
            <span class="logo-dark">Industries</span>
        </a>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <!-- Шаги -->
        <div class="order-steps">
            <div class="step completed">
                <div class="step-number">✓</div>
                <div class="step-label">Выбор рейса</div>
            </div>
            <div class="step completed">
                <div class="step-number">✓</div>
                <div class="step-label">Оформление</div>
            </div>
            <div class="step active">
                <div class="step-number">3</div>
                <div class="step-label">Оплата</div>
            </div>
            <div class="step pending">
                <div class="step-number">4</div>
                <div class="step-label">Подтверждение</div>
            </div>
        </div>
        
        <!-- Карточка оплаты -->
        <div class="payment-card">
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
            
            <h1 class="payment-title">Оплата заказа</h1>
            
            @if($order)
                <p class="payment-subtitle">
                    Заказ №{{ $order->order_number }} | 
                    {{ $order->route_from }} → {{ $order->route_to }}, 
                    {{ $order->departure_time->format('d.m.Y H:i') }}
                </p>
                
                <!-- Сумма заказа -->
                <div class="order-summary">
                    @foreach($order->tickets as $ticket)
                    <div class="summary-item">
                        <span>
                            {{ $ticket->passenger_name }} 
                            ({{ $ticket->tariff == 'adult' ? 'Полный' : ($ticket->tariff == 'child' ? 'Детский' : 'Студенческий') }}, 
                            место {{ $ticket->seat_number }})
                        </span>
                        <span>{{ number_format($ticket->price, 0, ',', ' ') }} ₽</span>
                    </div>
                    @endforeach
                    
                    <div class="summary-item">
                        <span>Сбор за онлайн-продажу</span>
                        <span>150 ₽</span>
                    </div>
                    
                    <div class="summary-total">
                        <span class="total-label">Итого к оплате</span>
                        <span class="total-amount">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</span>
                    </div>
                </div>
                
                <!-- Способы оплаты -->
                <div class="payment-methods">
                    <h2 class="methods-title">Способ оплаты</h2>
                    
                    <div class="method-option selected" onclick="selectMethod('card')">
                        <div class="method-icon"><i class="fab fa-cc-visa"></i></div>
                        <div class="method-info">
                            <h4>Банковская карта</h4>
                            <p>VISA, MasterCard, МИР</p>
                        </div>
                    </div>
                    
                    <div class="method-option" onclick="selectMethod('mobile')">
                        <div class="method-icon"><i class="fas fa-mobile-alt"></i></div>
                        <div class="method-info">
                            <h4>Мобильный платеж</h4>
                            <p>Beeline, МТС, МегаФон, Tele2</p>
                        </div>
                    </div>
                    
                    <div class="method-option" onclick="selectMethod('yandex')">
                        <div class="method-icon"><i class="fas fa-wallet"></i></div>
                        <div class="method-info">
                            <h4>ЮMoney (Яндекс.Деньги)</h4>
                            <p>Оплата через кошелёк</p>
                        </div>
                    </div>
                </div>
                
                <!-- Форма оплаты -->
                <form method="POST" action="{{ route('payment.process') }}" id="paymentForm">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <input type="hidden" name="payment_method" id="paymentMethod" value="card">
                    
                    <div id="cardForm" class="card-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_number">Номер карты *</label>
                                <input type="text" 
                                       id="card_number" 
                                       name="card_number" 
                                       placeholder="0000 0000 0000 0000"
                                       required
                                       maxlength="19"
                                       oninput="formatCardNumber(this)">
                            </div>
                            
                            <div class="form-group">
                                <label for="card_holder">Имя держателя *</label>
                                <input type="text" 
                                       id="card_holder" 
                                       name="card_holder" 
                                       placeholder="IVAN IVANOV"
                                       required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry_date">Срок действия *</label>
                                <input type="text" 
                                       id="expiry_date" 
                                       name="expiry_date" 
                                       placeholder="MM/YY"
                                       required
                                       maxlength="5"
                                       oninput="formatExpiryDate(this)">
                            </div>
                            
                            <div class="form-group">
                                <label for="cvv">CVV/CVC *</label>
                                <input type="password" 
                                       id="cvv" 
                                       name="cvv" 
                                       placeholder="123"
                                       required
                                       maxlength="3"
                                       oninput="this.value = this.value.replace(/\D/g, '')">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="payment-button" id="payButton">
                        Оплатить {{ number_format($order->total_amount, 0, ',', ' ') }} ₽
                    </button>
                </form>
            @else
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p style="margin-bottom: 20px;">Заказ не найден</p>
                    <a href="{{ route('order.select-route') }}" class="payment-button" style="display: inline-block; width: auto; padding: 12px 24px;">
                        Выбрать рейс
                    </a>
                </div>
            @endif
            
            <p class="payment-note">
                После оплаты на ваш телефон придёт SMS с подтверждением и электронный билет.
            </p>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Безопасные платежи.</p>
    </footer>

    <script>
    let selectedMethod = 'card';
    
    function selectMethod(method) {
        // Убираем выделение у всех методов
        document.querySelectorAll('.method-option').forEach(el => {
            el.classList.remove('selected');
        });
        
        // Добавляем выделение выбранному методу
        event.currentTarget.classList.add('selected');
        
        // Обновляем скрытое поле
        document.getElementById('paymentMethod').value = method;
        
        // Показываем/скрываем форму карты
        const cardForm = document.getElementById('cardForm');
        if (method === 'card') {
            cardForm.style.display = 'block';
            // Активируем обязательные поля
            document.getElementById('card_number').required = true;
            document.getElementById('card_holder').required = true;
            document.getElementById('expiry_date').required = true;
            document.getElementById('cvv').required = true;
        } else {
            cardForm.style.display = 'none';
            // Деактивируем обязательные поля
            document.getElementById('card_number').required = false;
            document.getElementById('card_holder').required = false;
            document.getElementById('expiry_date').required = false;
            document.getElementById('cvv').required = false;
        }
        
        selectedMethod = method;
    }
    
    function formatCardNumber(input) {
        // Убираем все нецифровые символы
        let value = input.value.replace(/\D/g, '');
        
        // Форматируем с пробелами
        if (value.length > 0) {
            value = value.match(/.{1,4}/g).join(' ');
        }
        
        // Ограничиваем длину
        if (value.length > 19) {
            value = value.substring(0, 19);
        }
        
        input.value = value;
    }
    
    function formatExpiryDate(input) {
        // Убираем все нецифровые символы
        let value = input.value.replace(/\D/g, '');
        
        // Форматируем как MM/YY
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        
        input.value = value;
    }
    
    // Обработка отправки формы
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const method = document.getElementById('paymentMethod').value;
        
        if (method === 'card') {
            // Валидация карты
            const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
            const expiryDate = document.getElementById('expiry_date').value;
            const cvv = document.getElementById('cvv').value;
            
            if (cardNumber.length !== 16) {
                e.preventDefault();
                alert('Номер карты должен содержать 16 цифр');
                return;
            }
            
            if (!/^\d{2}\/\d{2}$/.test(expiryDate)) {
                e.preventDefault();
                alert('Введите срок действия в формате MM/YY');
                return;
            }
            
            if (cvv.length !== 3) {
                e.preventDefault();
                alert('CVV код должен содержать 3 цифры');
                return;
            }
            
            // Проверка срока действия
            const [month, year] = expiryDate.split('/');
            const currentYear = new Date().getFullYear() % 100;
            const currentMonth = new Date().getMonth() + 1;
            
            if (parseInt(year) < currentYear || 
                (parseInt(year) === currentYear && parseInt(month) < currentMonth)) {
                e.preventDefault();
                alert('Срок действия карты истек');
                return;
            }
        }
        
        // Показываем индикатор загрузки
        const button = document.getElementById('payButton');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Обработка...';
        button.disabled = true;
        
        // Автоматическое восстановление через 5 секунд если что-то пошло не так
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        }, 5000);
    });
    </script>
</body>
</html>