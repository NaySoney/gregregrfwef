<header class="header">
    <div class="header-content">
        <a href="{{ Auth::check() ? route('home') : url('/') }}" class="logo">
            <span class="logo-blue">Stark</span>
            <span class="logo-dark">Industries</span>
        </a>
        
        <nav class="main-nav">
            @auth
                <!-- Для авторизованных пользователей -->
                <a href="{{ route('home') }}" 
                   class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Главная
                </a>
                <a href="{{ route('schedule') }}" 
                   class="nav-link {{ request()->routeIs('schedule*') ? 'active' : '' }}">
                    Расписание
                </a>
                <a href="{{ route('order.create') }}" 
                   class="nav-link {{ request()->routeIs('order*') ? 'active' : '' }}">
                    Купить билет
                </a>
                <a href="{{ route('contacts') }}" 
                   class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}">
                    Контакты
                </a>
            @else
                <!-- Для гостей -->
                <a href="{{ url('/') }}" 
                   class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                    Главная
                </a>
                <a href="{{ route('schedule') }}" 
                   class="nav-link {{ request()->routeIs('schedule*') ? 'active' : '' }}">
                    Расписание
                </a>
                <a href="{{ route('login') }}" class="nav-link">
                    Купить билет
                </a>
                <a href="{{ route('contacts') }}" 
                   class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}">
                    Контакты
                </a>
            @endauth
        </nav>
        
        <div class="user-section">
            @auth
                <!-- Если пользователь авторизован -->
                <div class="user-profile" id="userProfile">
                    <div class="user-info-wrapper">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->full_name ?? 'П', 0, 2)) }}
                        </div>
                        <div class="user-info">
                            <div class="user-name">{{ auth()->user()->full_name ?? 'Пользователь' }}</div>
                            <div class="user-email">{{ auth()->user()->email ?? '' }}</div>
                        </div>
                        <i class="fas fa-chevron-down" style="font-size: 12px; color: #666;"></i>
                    </div>
                    
                    <div class="user-dropdown" id="userDropdown">
                        <a href="{{ route('profile.index') }}" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>Личный кабинет</span>
                        </a>
                        
                        <div class="dropdown-divider"></div>
                        
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="dropdown-item logout-btn">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Выйти</span>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="dropdown-overlay" id="dropdownOverlay"></div>
                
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

<style>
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
    
    .user-profile {
        position: relative;
        cursor: pointer;
    }
    
    .user-info-wrapper {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 8px 12px;
        border-radius: 8px;
        transition: background 0.3s;
    }
    
    .user-info-wrapper:hover {
        background: #F8F9FA;
    }
    
    .user-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        width: 200px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        z-index: 1000;
        display: none;
        margin-top: 5px;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
    
    .user-dropdown.active {
        display: block;
        animation: dropdownFade 0.2s ease;
    }
    
    @keyframes dropdownFade {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        text-decoration: none;
        color: #333;
        transition: background 0.3s;
        border-bottom: 1px solid #f8f9fa;
        width: 100%;
        background: none;
        border: none;
        text-align: left;
        font-size: 14px;
        cursor: pointer;
    }
    
    .dropdown-item:hover {
        background: #F8F9FA;
        color: #0D6EFD;
    }
    
    .dropdown-item i {
        width: 20px;
        color: #666;
    }
    
    .dropdown-divider {
        height: 1px;
        background: #e9ecef;
        margin: 5px 0;
    }
    
    .logout-btn {
        color: #dc3545 !important;
    }
    
    .logout-btn i {
        color: #dc3545 !important;
    }
    
    .logout-btn:hover {
        color: #dc3545 !important;
        background: #f8f9fa !important;
    }
    
    .dropdown-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 999;
        display: none;
    }
    
    .dropdown-overlay.active {
        display: block;
    }
    
    .main-content {
        padding-top: 117px;
        max-width: 1440px;
        margin: 0 auto;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userProfile = document.getElementById('userProfile');
    const userDropdown = document.getElementById('userDropdown');
    const dropdownOverlay = document.getElementById('dropdownOverlay');
    
    if (userProfile) {
        function toggleDropdown() {
            userDropdown.classList.toggle('active');
            dropdownOverlay.classList.toggle('active');
        }
        
        userProfile.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown();
        });
        
        dropdownOverlay.addEventListener('click', function() {
            toggleDropdown();
        });
        
        document.addEventListener('click', function(e) {
            if (!userProfile.contains(e.target) && userDropdown.classList.contains('active')) {
                toggleDropdown();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && userDropdown.classList.contains('active')) {
                toggleDropdown();
            }
        });
    }
    
    // Функция для определения активной страницы
    function setActiveNav() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            // Убираем все активные классы
            link.classList.remove('active');
            
            const linkHref = link.getAttribute('href');
            
            // Проверяем точное соответствие
            if (linkHref === currentPath) {
                link.classList.add('active');
            }
            // Специальная проверка для главной
            else if (currentPath === '/' && linkHref === '/') {
                link.classList.add('active');
            }
            // Для home страницы
            else if (currentPath === '/home' && (linkHref === '/home' || linkHref.includes('home'))) {
                link.classList.add('active');
            }
            // Для контактов
            else if (currentPath === '/contacts' && linkHref === '/contacts') {
                link.classList.add('active');
            }
            // Для расписания
            else if (currentPath === '/schedule' && linkHref === '/schedule') {
                link.classList.add('active');
            }
        });
    }
    
    setActiveNav();
});
</script>