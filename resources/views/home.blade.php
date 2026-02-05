@extends('layouts.master')

@section('title', 'Главная | Stark Industries')

@push('styles')
<style>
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
    }
</style>
@endpush

@section('content')
<section class="hero-section">
    <h1 class="hero-title">Добро пожаловать, {{ auth()->user()->full_name ?? 'Пользователь' }}!</h1>
    <p class="hero-subtitle">
        Вы успешно вошли в систему Stark Industries
    </p>
    
    <a href="{{ route('schedule') }}" class="search-button">
        <i class="fas fa-search"></i> Найти рейс
    </a>
</section>

<div class="features-grid">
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
    
    <a href="{{ route('order.select-route') }}" class="feature-card">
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
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const heroSection = document.querySelector('.hero-section');
    const featureCards = document.querySelectorAll('.feature-card');
    
    heroSection.style.opacity = '0';
    heroSection.style.transform = 'translateY(20px)';
    
    featureCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
    });
    
    setTimeout(() => {
        heroSection.style.transition = 'opacity 0.6s, transform 0.6s';
        heroSection.style.opacity = '1';
        heroSection.style.transform = 'translateY(0)';
    }, 100);
    
    featureCards.forEach((card, index) => {
        setTimeout(() => {
            card.style.transition = 'opacity 0.6s, transform 0.6s';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 300 + (index * 100));
    });
});
</script>
@endpush