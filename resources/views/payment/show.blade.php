<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оплата заказа | Stark Industries</title>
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
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="logo">
            <span class="logo-blue">Stark</span>
            <span class="logo-dark">Industries</span>
        </div>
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
            <h1 class="payment-title">Оплата заказа</h1>
            <p class="payment-subtitle">Заказ №24567 | Красноярск RUS → Агинское, 27.01.2025 01:01</p>
            
            <!-- Сумма заказа -->
            <div class="order-summary">
                <div class="summary-item">
                    <span>Билет полный (место 10)</span>
                    <span>1 500 ₽</span>
                </div>
                <div class="summary-item">
                    <span>Билет детский (место 11)</span>
                    <span>1 200 ₽</span>
                </div>
                <div class="summary-item">
                    <span>Сбор за онлайн-продажу</span>
                    <span>150 ₽</span>
                </div>
                <div class="summary-total">
                    <span class="total-label">Итого к оплате</span>
                    <span class="total-amount">2 850 ₽</span>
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
            
            <!-- Кнопка оплаты -->
            <button class="payment-button" onclick="processPayment()">
                Оплатить 2 850 ₽
            </button>
            
            <p class="payment-note">
                После оплаты на ваш телефон придёт SMS с подтверждением и электронный билет.
            </p>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© 2025 Stark Industries. Безопасные платежи.</p>
    </footer>

    <script>
        function selectMethod(method) {
            // Убираем выделение у всех методов
            document.querySelectorAll('.method-option').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Добавляем выделение выбранному методу
            event.currentTarget.classList.add('selected');
        }
        
        function processPayment() {
            const button = document.querySelector('.payment-button');
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Обработка...';
            button.disabled = true;
            
            // Симуляция оплаты
            setTimeout(() => {
                alert('Оплата успешно завершена! Билеты отправлены на вашу почту.');
                button.innerHTML = 'Оплатить 2 850 ₽';
                button.disabled = false;
            }, 2000);
        }
    </script>
</body>
</html>