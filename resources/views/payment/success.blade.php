<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оплата успешна | Stark Industries</title>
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
        
        .main-content {
            padding: 40px 0;
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
            padding: 0 20px;
        }
        
        .success-card {
            background: white;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            padding: 60px 40px;
            margin-top: 40px;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            color: white;
            font-size: 40px;
        }
        
        .success-title {
            color: #212529;
            font-size: 31px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .success-subtitle {
            color: #666666;
            font-size: 17.6px;
            margin-bottom: 40px;
        }
        
        .order-info {
            background: #F8F9FA;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #DDDDDD;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666666;
            font-size: 15.1px;
        }
        
        .info-value {
            color: #212529;
            font-size: 15.1px;
            font-weight: 700;
        }
        
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 16px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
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
        
        .info-box {
            background: #E7F1FF;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .info-box i {
            color: #0D6EFD;
            margin-right: 10px;
        }
        
        @media (max-width: 768px) {
            .success-card {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-blue">Stark</span>
            <span class="logo-dark">Industries</span>
        </a>
    </header>

    <main class="main-content">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h1 class="success-title">Оплата успешно завершена!</h1>
            <p class="success-subtitle">Ваш заказ подтверждён. Электронный билет отправлен на вашу почту.</p>
            
            @if($order)
            <div class="order-info">
                <div class="info-item">
                    <span class="info-label">Номер заказа</span>
                    <span class="info-value">{{ $order->order_number }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Дата оплаты</span>
                    <span class="info-value">{{ $order->paid_at ? $order->paid_at->format('d.m.Y H:i') : now()->format('d.m.Y H:i') }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Сумма</span>
                    <span class="info-value">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Способ оплаты</span>
                    <span class="info-value">
                        @if($order->payment_method == 'card')
                            Банковская карта
                        @elseif($order->payment_method == 'mobile')
                            Мобильный платёж
                        @elseif($order->payment_method == 'yandex')
                            ЮMoney
                        @else
                            {{ $order->payment_method }}
                        @endif
                    </span>
                </div>
            </div>
            
            <div class="info-box">
                <p><i class="fas fa-info-circle"></i> <strong>Важная информация</strong></p>
                <ul style="margin-top: 10px; padding-left: 20px;">
                    <li>Билет отправлен на ваш email</li>
                    <li>При посадке предъявите паспорт и номер заказа</li>
                    <li>Приходите на посадку за 30 минут до отправления</li>
                    <li>Билеты также доступны в разделе "Мои заказы"</li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i> На главную
                </a>
                
                <a href="{{ route('profile.orders') }}" class="btn btn-secondary">
                    <i class="fas fa-ticket-alt"></i> Мои заказы
                </a>
            </div>
            @else
            <div style="color: #666; padding: 20px;">
                <p>Информация о заказе не найдена</p>
                <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top: 20px;">
                    На главную
                </a>
            </div>
            @endif
        </div>
    </main>

    <footer class="footer">
        <p class="footer-text">© {{ date('Y') }} Stark Industries. Оплата завершена успешно.</p>
    </footer>
</body>
</html>