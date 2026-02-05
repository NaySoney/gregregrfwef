@extends('layouts.master')

@section('title', 'Мои заказы | Stark Industries')

@push('styles')
<style>
    .orders-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .orders-list {
        background: white;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        overflow: hidden;
    }
    
    .order-item {
        padding: 25px;
        border-bottom: 1px solid #EEEEEE;
        transition: all 0.3s;
    }
    
    .order-item:hover {
        background: #F8F9FA;
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .order-number {
        color: #212529;
        font-size: 18px;
        font-weight: 700;
    }
    
    .order-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    
    .status-pending {
        background: #FFF3CD;
        color: #856404;
    }
    
    .status-paid {
        background: #D4EDDA;
        color: #155724;
    }
    
    .status-cancelled {
        background: #F8D7DA;
        color: #721C24;
    }
    
    .order-details {
        color: #666666;
        font-size: 14px;
        margin-bottom: 10px;
    }
    
    .order-passengers {
        background: #F8F9FA;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }
    
    .passenger-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #EEEEEE;
    }
    
    .passenger-item:last-child {
        border-bottom: none;
    }
    
    .order-actions {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }
    
    .action-btn {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .btn-primary {
        background: #0D6EFD;
        color: white;
        border: none;
    }
    
    .btn-primary:hover {
        background: #0b5ed7;
    }
    
    .btn-secondary {
        background: white;
        color: #0D6EFD;
        border: 1px solid #0D6EFD;
    }
    
    .btn-secondary:hover {
        background: #F0F7FF;
    }
    
    .empty-orders {
        text-align: center;
        padding: 60px 20px;
        color: #666666;
    }
    
    .empty-icon {
        font-size: 48px;
        color: #DDDDDD;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="orders-container">
    <h1 style="color: #212529; font-size: 31.6px; font-weight: 700; margin-bottom: 30px;">Мои заказы</h1>
    
    @if($orders->count() > 0)
    <div class="orders-list">
        @foreach($orders as $order)
        <div class="order-item">
            <div class="order-header">
                <div class="order-number">Заказ №{{ $order->order_number }}</div>
                <div class="order-status status-{{ $order->status }}">
                    {{ $order->status_ru }}
                </div>
            </div>
            
            <div class="order-details">
                <strong>Маршрут:</strong> {{ $order->route_from }} → {{ $order->route_to }}<br>
                <strong>Дата отправления:</strong> {{ $order->formatted_departure }}<br>
                <strong>Количество пассажиров:</strong> {{ $order->total_passengers }}<br>
                <strong>Сумма:</strong> {{ $order->formatted_total }}
                @if($order->payment_method)
                <br><strong>Способ оплаты:</strong> {{ $order->payment_method }}
                @endif
            </div>
            
            @if($order->tickets->count() > 0)
            <div class="order-passengers">
                <h4 style="color: #333333; font-size: 16px; font-weight: 700; margin-bottom: 10px;">Пассажиры:</h4>
                @foreach($order->tickets as $ticket)
                <div class="passenger-item">
                    <div>
                        {{ $ticket->passenger_name }} ({{ $ticket->tariff_ru }})
                        <br>
                        <small>Паспорт: {{ $ticket->passenger_passport }}, Место: {{ $ticket->seat_number }}</small>
                    </div>
                    <div>
                        {{ $ticket->formatted_price }}
                    </div>
                </div>
                @endforeach
            </div>
            @endif
            
            <div class="order-actions">
                @if($order->status === 'paid')
                <a href="#" class="action-btn btn-primary">
                    <i class="fas fa-print"></i> Распечатать билет
                </a>
                @endif
                
                @if($order->status === 'pending')
                <a href="{{ route('payment.index') }}?order_id={{ $order->id }}" class="action-btn btn-primary">
                    <i class="fas fa-credit-card"></i> Оплатить
                </a>
                @endif
                
                @if($order->status === 'paid')
                <a href="#" class="action-btn btn-secondary">
                    <i class="fas fa-info-circle"></i> Детали
                </a>
                @endif
            </div>
        </div>
        @endforeach
        
        <div style="padding: 20px;">
            {{ $orders->links() }}
        </div>
    </div>
    @else
    <div class="empty-orders">
        <div class="empty-icon">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <h3 style="color: #666666; margin-bottom: 10px;">У вас пока нет заказов</h3>
        <p style="color: #999999; margin-bottom: 20px;">Купите свой первый билет!</p>
        <a href="{{ route('order.select-route') }}" class="action-btn btn-primary" style="display: inline-block;">
            <i class="fas fa-search"></i> Найти рейс
        </a>
    </div>
    @endif
</div>
@endsection