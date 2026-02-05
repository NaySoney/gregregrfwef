<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои обращения | Stark Industries</title>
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
        
        /* Шапка с навигацией */
        .header {
            width: 100%;
            padding: 20px 40px;
            background: white;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .header-content {
            max-width: 1440px;
            margin: 0 auto;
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
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
        }
        
        .nav-link.active {
            color: #0D6EFD;
            font-weight: 700;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 20px;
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
        
        /* Основной контент */
        .main-content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
        }
        
        /* Сайдбар */
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 24px;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .menu-item {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 8px;
            cursor: pointer;
            color: #333333;
            font-size: 15.1px;
            text-decoration: none;
            display: block;
        }
        
        .menu-item.active {
            background: #E7F1FF;
            color: #0D6EFD;
            font-weight: 700;
        }
        
        .menu-item:hover {
            background: #F8F9FA;
        }
        
        /* Основной контент */
        .profile-content {
            flex: 1;
            background: white;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 30px;
        }
        
        .section-title {
            color: #212529;
            font-size: 23.8px;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 11px;
            border-bottom: 1px solid #EEEEEE;
        }
        
        /* Стили для обратной связи */
        .feedback-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .feedback-count {
            color: #666;
            font-size: 14px;
        }
        
        .new-feedback-btn {
            display: inline-block;
            background: #0D6EFD;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .new-feedback-btn:hover {
            background: #0b5ed7;
        }
        
        .new-feedback-btn i {
            margin-right: 8px;
        }
        
        /* Список обращений */
        .feedback-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .feedback-card {
            padding: 20px;
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            transition: all 0.3s;
        }
        
        .feedback-card:hover {
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .feedback-title {
            color: #333333;
            font-size: 17.2px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .feedback-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #666666;
            font-size: 13.8px;
        }
        
        .feedback-id {
            font-weight: 600;
            color: #0D6EFD;
        }
        
        .feedback-date {
            color: #666;
        }
        
        .feedback-body {
            margin-bottom: 15px;
        }
        
        .feedback-message {
            color: #333;
            line-height: 1.6;
            margin-bottom: 10px;
            white-space: pre-wrap;
        }
        
        .feedback-phone {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        
        .feedback-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f0f0f0;
            padding-top: 15px;
        }
        
        .feedback-email {
            color: #666;
            font-size: 14px;
        }
        
        .feedback-email i {
            color: #0D6EFD;
            margin-right: 5px;
        }
        
        /* Статусы обращений */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13.8px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-new {
            background: #E7F1FF;
            color: #0D6EFD;
        }
        
        .status-in_progress {
            background: #FFF3CD;
            color: #856404;
        }
        
        .status-resolved {
            background: #D4EDDA;
            color: #155724;
        }
        
        .status-closed {
            background: #F8F9FA;
            color: #666;
        }
        
        /* Тема обращения */
        .feedback-subject {
            background: #F8F9FA;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 14px;
            color: #555;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        /* Сообщение о пустых обращениях */
        .empty-message {
            text-align: center;
            padding: 60px 40px;
            color: #666666;
        }
        
        .empty-message i {
            font-size: 48px;
            color: #DDDDDD;
            margin-bottom: 20px;
        }
        
        .empty-message h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .empty-message p {
            margin-bottom: 25px;
            font-size: 15px;
        }
        
        /* Пагинация */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .pagination-link {
            padding: 8px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .pagination-link:hover {
            background: #f0f0f0;
        }
        
        .pagination-link.active {
            background: #0D6EFD;
            color: white;
            border-color: #0D6EFD;
        }
        
        .pagination-link.disabled {
            color: #999;
            cursor: not-allowed;
        }
        
        /* Модальное окно для нового обращения */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #666;
            cursor: pointer;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .modal-close:hover {
            background: #f0f0f0;
        }
        
        .modal-body {
            padding: 30px;
        }
        
        /* Форма в модальном окне */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #0D6EFD;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-help {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .btn-primary {
            background: #0D6EFD;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-primary:hover {
            background: #0b5ed7;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        /* Сообщения об успехе/ошибке */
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
        
        /* Адаптивность */
        @media (max-width: 900px) {
            .main-content {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .main-nav {
                order: 3;
                margin-top: 20px;
            }
            
            .feedback-header {
                flex-direction: column;
                gap: 10px;
            }
            
            .feedback-footer {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
        
        @media (max-width: 480px) {
            .modal-content {
                width: 95%;
                margin: 10px;
            }
            
            .modal-header,
            .modal-body,
            .modal-footer {
                padding: 15px 20px;
            }

            .footer-text {
    color: #666666;
    font-size: 14.8px;
    text-align: center; /* Уже есть */
}
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="header-content">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-blue">Stark</span>
                <span class="logo-dark">Industries</span>
            </a>
            
            <nav class="main-nav">
                <a href="{{ route('home') }}" class="nav-link">Главная</a>
                <a href="{{ route('schedule') }}" class="nav-link">Расписание</a>
                <a href="{{ route('order.create') }}" class="nav-link">Купить билет</a>
                <a href="{{ route('contacts') }}" class="nav-link">Контакты</a>
            </nav>
            
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->full_name ?? 'П', 0, 2)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ $user->full_name ?? 'Иван Петров' }}</div>
                    <div class="user-email">{{ $user->email ?? 'ivan@example.com' }}</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Основной контент -->
    <main class="main-content">
        <!-- Сайдбар -->
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="{{ route('profile.index') }}" class="menu-item">Профиль</a></li>
                <li><a href="{{ route('profile.feedback') }}" class="menu-item active">Мои обращения</a></li>
                <li><a href="{{ route('profile.edit') }}" class="menu-item">Настройки</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="menu-item" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                            Выйти
                        </button>
                    </form>
                </li>
            </ul>
        </div>
        
        <!-- Основной контент -->
        <div class="profile-content">
            <h2 class="section-title">Мои обращения</h2>
            
            <!-- Кнопки действий -->
            <div class="feedback-actions">
                <div class="feedback-count">
                    Всего обращений: {{ $feedbacks->total() ?? 0 }}
                </div>
                <button class="new-feedback-btn" id="newFeedbackBtn">
                    <i class="fas fa-plus"></i> Новое обращение
                </button>
            </div>
            
            <!-- Сообщения об успехе/ошибке -->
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
            
            <!-- Список обращений -->
            <div class="feedback-list">
                @if($feedbacks->count() > 0)
                    @foreach($feedbacks as $feedback)
                    <div class="feedback-card">
                        <div class="feedback-header">
                            <div>
                                <div class="feedback-title">
                                    @php
                                        $subjectMap = [
                                            'technical' => 'Техническая проблема',
                                            'payment' => 'Вопрос по оплате',
                                            'schedule' => 'Расписание и маршруты',
                                            'suggestion' => 'Предложение по улучшению',
                                            'other' => 'Другое'
                                        ];
                                        $subjectText = $subjectMap[$feedback->subject] ?? $feedback->subject;
                                    @endphp
                                    {{ $subjectText }}
                                </div>
                                <div class="feedback-meta">
                                    <span class="feedback-id">#{{ $feedback->id }}</span>
                                    <span class="feedback-date">{{ $feedback->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                            </div>
                            <div>
                                @php
                                    $statusClass = 'status-new';
                                    $statusText = 'Новое';
                                    if($feedback->status == 'in_progress') {
                                        $statusClass = 'status-in_progress';
                                        $statusText = 'В обработке';
                                    } elseif($feedback->status == 'resolved') {
                                        $statusClass = 'status-resolved';
                                        $statusText = 'Решено';
                                    } elseif($feedback->status == 'closed') {
                                        $statusClass = 'status-closed';
                                        $statusText = 'Закрыто';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    @if($feedback->status == 'new')
                                        <i class="fas fa-clock"></i>
                                    @elseif($feedback->status == 'in_progress')
                                        <i class="fas fa-spinner"></i>
                                    @elseif($feedback->status == 'resolved')
                                        <i class="fas fa-check-circle"></i>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                    @endif
                                    {{ $statusText }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="feedback-body">
                            <div class="feedback-message">{{ $feedback->message }}</div>
                            @if($feedback->phone)
                                <div class="feedback-phone">
                                    <i class="fas fa-phone"></i> Телефон: {{ $feedback->phone }}
                                </div>
                            @endif
                        </div>
                        
                        <div class="feedback-footer">
                            <div class="feedback-email">
                                <i class="fas fa-envelope"></i> {{ $feedback->email }}
                            </div>
                            <div class="feedback-meta">
                                <span>Ответ от: {{ $feedback->response_date ? $feedback->response_date->format('d.m.Y H:i') : 'Баглова' }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Пагинация -->
                    @if($feedbacks->hasPages())
                    <div class="pagination">
                        @if($feedbacks->onFirstPage())
                            <span class="pagination-link disabled">← Назад</span>
                        @else
                            <a href="{{ $feedbacks->previousPageUrl() }}" class="pagination-link">← Назад</a>
                        @endif
                        
                        @foreach(range(1, $feedbacks->lastPage()) as $page)
                            @if($page == $feedbacks->currentPage())
                                <span class="pagination-link active">{{ $page }}</span>
                            @else
                                <a href="{{ $feedbacks->url($page) }}" class="pagination-link">{{ $page }}</a>
                            @endif
                        @endforeach
                        
                        @if($feedbacks->hasMorePages())
                            <a href="{{ $feedbacks->nextPageUrl() }}" class="pagination-link">Вперед →</a>
                        @else
                            <span class="pagination-link disabled">Вперед →</span>
                        @endif
                    </div>
                    @endif
                    
                @else
                    <div class="empty-message">
                        <i class="fas fa-comments"></i>
                        <h3>Обращений пока нет</h3>
                        <p>Вы ещё не отправляли обращения в службу поддержки</p>
                        <button class="new-feedback-btn" id="newFeedbackBtn2" style="margin-top: 20px;">
                            <i class="fas fa-plus"></i> Создать первое обращение
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <p class="footer-text">© 2025 Stark Industries. Личный кабинет.</p>
    </footer>

    <!-- Модальное окно нового обращения -->
    <div class="modal-overlay" id="feedbackModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Новое обращение</h3>
                <button class="modal-close" id="modalClose">&times;</button>
            </div>
            
            <form method="POST" action="{{ route('feedback.store') }}" id="feedbackForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="modal_name">Ваше имя *</label>
                        <input type="text" 
                               class="form-control" 
                               id="modal_name" 
                               name="name"
                               value="{{ $user->full_name ?? '' }}"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="modal_email">Email для ответа *</label>
                        <input type="email" 
                               class="form-control" 
                               id="modal_email" 
                               name="email"
                               value="{{ $user->email ?? '' }}"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="modal_subject">Тема обращения *</label>
                        <select class="form-control" id="modal_subject" name="subject" required>
                            <option value="">Выберите тему</option>
                            <option value="technical">Техническая проблема</option>
                            <option value="payment">Вопрос по оплате</option>
                            <option value="schedule">Расписание и маршруты</option>
                            <option value="suggestion">Предложение по улучшению</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="modal_message">Сообщение *</label>
                        <textarea class="form-control" 
                                  id="modal_message" 
                                  name="message" 
                                  placeholder="Опишите вашу проблему или вопрос подробно..."
                                  required></textarea>
                        <div class="form-help">Минимум 10 символов</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="modal_phone">Телефон для связи (необязательно)</label>
                        <input type="tel" 
                               class="form-control" 
                               id="modal_phone" 
                               name="phone"
                               value="{{ $user->phone ?? '' }}"
                               placeholder="+7 (XXX) XXX-XX-XX">
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelBtn">Отмена</button>
                    <button type="submit" class="btn-primary">Отправить обращение</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Управление модальным окном
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('feedbackModal');
            const openButtons = [document.getElementById('newFeedbackBtn'), document.getElementById('newFeedbackBtn2')];
            const closeButton = document.getElementById('modalClose');
            const cancelButton = document.getElementById('cancelBtn');
            const form = document.getElementById('feedbackForm');
            
            // Открытие модального окна
            openButtons.forEach(btn => {
                if (btn) {
                    btn.addEventListener('click', function() {
                        modal.classList.add('active');
                    });
                }
            });
            
            // Закрытие модального окна
            function closeModal() {
                modal.classList.remove('active');
            }
            
            closeButton.addEventListener('click', closeModal);
            cancelButton.addEventListener('click', closeModal);
            
            // Закрытие при клике вне модального окна
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
            
            // Закрытие по Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) {
                    closeModal();
                }
            });
            
            // Маска для телефона
            const phoneInput = document.getElementById('modal_phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 0) {
                        if (value.startsWith('7') || value.startsWith('8')) {
                            value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4, 7) + '-' + value.substring(7, 9) + '-' + value.substring(9, 11);
                        } else {
                            value = '+7 (' + value.substring(0, 3) + ') ' + value.substring(3, 6) + '-' + value.substring(6, 8) + '-' + value.substring(8, 10);
                        }
                    }
                    e.target.value = value.substring(0, 18);
                });
            }
            
            // Обработка отправки формы
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Можно добавить дополнительную валидацию здесь
                    const message = document.getElementById('modal_message');
                    if (message.value.length < 10) {
                        e.preventDefault();
                        alert('Сообщение должно содержать минимум 10 символов');
                        message.focus();
                    }
                });
            }
        });
    </script>
</body>
</html>