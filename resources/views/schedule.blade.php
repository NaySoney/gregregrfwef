@extends('layouts.app')

@section('title', 'Расписание рейсов | Stark Industries')

@push('styles')
<style>
    .page-title {
        color: #212529;
        font-size: 31.6px;
        font-weight: 700;
        margin-bottom: 20px;
        text-align: center;
    }
    
    /* Поиск рейсов */
    .search-container {
        width: 960px;
        height: 178px;
        background: white;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        margin: 0 auto 30px;
        padding: 24px;
    }
    
    .search-form {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    
    .search-group {
        display: flex;
        flex-direction: column;
    }
    
    .search-label {
        color: #333333;
        font-size: 15.6px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .search-input {
        width: 100%;
        height: 45px;
        background: #EFEFEF;
        border: 1px solid #CCCCCC;
        border-radius: 8px;
        padding: 13px 17px;
        font-size: 14.6px;
        color: #000000;
    }
    
    .search-button {
        width: 100%;
        height: 39px;
        background: #0D6EFD;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 13.1px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 20px;
        grid-column: 1 / -1;
    }
    
    /* Список рейсов */
    .schedule-list {
        width: 960px;
        margin: 0 auto;
        background: white;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        overflow: hidden;
    }
    
    .schedule-item {
        padding: 30px 24px;
        border-bottom: 1px solid #EEEEEE;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .schedule-item:last-child {
        border-bottom: none;
    }
    
    .schedule-time {
        color: #212529;
        font-size: 26.4px;
        font-weight: 700;
    }
    
    .schedule-route {
        color: #212529;
        font-size: 18.1px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .schedule-details {
        color: #666666;
        font-size: 14.9px;
        margin-bottom: 4px;
    }
    
    .schedule-arrival {
        color: #666666;
        font-size: 15.6px;
        font-weight: 700;
    }
    
    .schedule-info {
        flex: 1;
        margin-left: 30px;
    }
    
    .schedule-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .seats-badge {
        width: 83.5px;
        height: 30px;
        background: #E7F1FF;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0D6EFD;
        font-size: 15.3px;
        font-weight: 700;
    }
    
    .details-button {
        width: 91.5px;
        height: 39px;
        background: white;
        border: 2px solid #0D6EFD;
        border-radius: 8px;
        color: #0D6EFD;
        font-size: 12.8px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .details-button:hover {
        background: #0D6EFD;
        color: white;
    }
    
    @media (max-width: 1200px) {
        .search-container,
        .schedule-list {
            width: 90%;
        }
    }
    
    @media (max-width: 768px) {
        .search-form {
            grid-template-columns: 1fr;
        }
        
        .schedule-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }
        
        .schedule-actions {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>
@endpush

@section('content')
    
    
    <!-- Поиск рейсов -->
    <div class="search-container">
        <form class="search-form" method="GET" action="{{ route('schedule') }}">
            <div class="search-group">
                <label class="search-label">Откуда</label>
                <input type="text" class="search-input" placeholder="Красноярск" name="from">
            </div>
            
            <div class="search-group">
                <label class="search-label">Куда</label>
                <input type="text" class="search-input" placeholder="Москва" name="to">
            </div>
            
            <div class="search-group">
                <label class="search-label">Дата</label>
                <input type="date" class="search-input" name="date" value="{{ date('Y-m-d') }}">
            </div>
            
            <button type="submit" class="search-button">Найти рейсы</button>
        </form>
    </div>
    
    <!-- Список рейсов -->
    <div class="schedule-list">
        <!-- Рейс 1 -->
        <div class="schedule-item">
            <div class="schedule-time">08:00</div>
            <div class="schedule-info">
                <div class="schedule-route">Москва → Санкт-Петербург</div>
                <div class="schedule-details">ПАЗ-3205, 25 мест</div>
                <div class="schedule-arrival">Прибытие: 13:00</div>
            </div>
            <div class="schedule-actions">
                <div class="seats-badge">15 мест</div>
                @auth
                    <a href="{{ route('order.create') }}" class="details-button">Купить</a>
                @else
                    <a href="{{ route('login') }}" class="details-button">Купить</a>
                @endauth
            </div>
        </div>
        
        <!-- Рейс 2 -->
        <div class="schedule-item">
            <div class="schedule-time">10:30</div>
            <div class="schedule-info">
                <div class="schedule-route">Москва → Казань</div>
                <div class="schedule-details">ЛИАЗ-5292, 30 мест</div>
                <div class="schedule-arrival">Прибытие: 18:00</div>
            </div>
            <div class="schedule-actions">
                <div class="seats-badge">8 мест</div>
                @auth
                    <a href="{{ route('order.create') }}" class="details-button">Купить</a>
                @else
                    <a href="{{ route('login') }}" class="details-button">Купить</a>
                @endauth
            </div>
        </div>
        
        <!-- Рейс 3 -->
        <div class="schedule-item">
            <div class="schedule-time">15:30</div>
            <div class="schedule-info">
                <div class="schedule-route">Красноярск → Агинское</div>
                <div class="schedule-details">ПАЗ-3205, 25 мест</div>
                <div class="schedule-arrival">Прибытие: 18:57</div>
            </div>
            <div class="schedule-actions">
                <div class="seats-badge">19 мест</div>
                @auth
                    <a href="{{ route('order.create') }}" class="details-button">Купить</a>
                @else
                    <a href="{{ route('login') }}" class="details-button">Купить</a>
                @endauth
            </div>
        </div>
        
        <!-- Рейс 4 -->
        <div class="schedule-item">
            <div class="schedule-time">17:10</div>
            <div class="schedule-info">
                <div class="schedule-route">Красноярск → Вятка</div>
                <div class="schedule-details">МАЗ-256, 40 мест</div>
                <div class="schedule-arrival">Прибытие: 20:37</div>
            </div>
            <div class="schedule-actions">
                <div class="seats-badge">12 мест</div>
                @auth
                    <a href="{{ route('order.create') }}" class="details-button">Купить</a>
                @else
                    <a href="{{ route('login') }}" class="details-button">Купить</a>
                @endauth
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Установка завтрашней даты по умолчанию
        const dateInput = document.querySelector('input[name="date"]');
        if (dateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const tomorrowStr = tomorrow.toISOString().split('T')[0];
            if (!dateInput.value) {
                dateInput.value = tomorrowStr;
            }
        }
    });
</script>
@endpush