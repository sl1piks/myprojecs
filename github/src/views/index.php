<?php
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../models/Repository.php';
require_once __DIR__ . '/../config/database.php';

Session::start();

$publicRepos = [];
try {
    $db = Database::getInstance();
    $repoModel = new Repository($db);
    $publicRepos = $repoModel->getPublicRepositories(12);
} catch (Exception $e) {
    // Ошибка при загрузке репозиториев
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GitHub Clone - Современная платформа для кода</title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link rel="stylesheet" href="/public/css/animations.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="/" class="logo">
                <svg viewBox="0 0 16 16" fill="currentColor">
                    <path d="M8 0c4.42 0 8 3.58 8 8a8.013 8.013 0 0 1-5.45 7.59c-.4.08-.55-.17-.55-.38 0-.27.01-1.13.01-2.2 0-.75-.25-1.23-.54-1.48 1.78-.2 3.65-.88 3.65-3.95 0-.88-.31-1.59-.82-2.15.08-.2.36-1.02-.08-2.12 0 0-.67-.22-2.2.82-.64-.18-1.32-.27-2-.27-.68 0-1.36.09-2 .27-1.53-1.03-2.2-.82-2.2-.82-.44 1.1-.16 1.92-.08 2.12-.51.56-.82 1.28-.82 2.15 0 3.06 1.86 3.75 3.64 3.95-.23.2-.44.55-.51 1.07-.46.21-1.61.55-2.33-.66-.15-.25-.6-.86-1.23-.85-.67.02-.27.38.01.53.34.19.73.9.82 1.13.16.39.55 1.04 1.56 1.04.21 0 .63-.04 1.04-.07 0 .67.01 1.3.01 1.49 0 .21-.15.45-.55.38A7.995 7.995 0 0 1 0 8c0-4.42 3.58-8 8-8Z"></path>
                </svg>
                GitHub Clone
            </a>

            <ul class="nav-links">
                <li><a href="#features">Возможности</a></li>
                <li><a href="#pricing">О сайте</a></li>
            </ul>

            <div>
                <?php if (Session::isAuthenticated()): ?>
                    <a href="/public/dashboard.php" class="glass-button glass-button-primary">Мой профиль</a>
                <?php else: ?>
                    <a href="/public/login.php" class="glass-button">Войти</a>
                    <a href="/public/register.php" class="glass-button glass-button-primary">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 80px 32px;">
        <div style="text-align: center; animation: slideInDown 0.8s ease-out; margin-bottom: 60px;">
            <h1 style="font-size: 56px; font-weight: 700; margin-bottom: 16px; background: linear-gradient(135deg, var(--accent), #4a9eff); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Добро пожаловать на GitHub Clone
            </h1>
            <p style="font-size: 20px; color: var(--text-secondary); margin-bottom: 32px; animation: slideInDown 0.8s ease-out 0.1s both;" class="animate-slide-down delay-1">
                Современная платформа для управления вашими проектами и кодом в топ стиле
            </p>

            <div style="display: flex; gap: 16px; justify-content: center; animation: slideInUp 0.8s ease-out 0.2s both;" class="animate-slide-up delay-2">
                <?php if (!Session::isAuthenticated()): ?>
                    <a href="/public/register.php" class="glass-button glass-button-primary" style="padding: 14px 32px; font-size: 16px;">Начать</a>
                    <a href="/public/login.php" class="glass-button" style="padding: 14px 32px; font-size: 16px;">Войти</a>
                <?php else: ?>
                    <a href="/public/dashboard.php" class="glass-button glass-button-primary" style="padding: 14px 32px; font-size: 16px;">Мои репозитории</a>
                <?php endif; ?>
            </div>
        </div>

        <div id="features" style="margin-top: 120px;">
            <h2 style="font-size: 40px; font-weight: 700; text-align: center; margin-bottom: 60px; animation: slideInUp 0.8s ease-out;" class="animate-slide-up">
                Ключевые возможности
            </h2>

            <div class="grid-3">
                <div class="card" style="animation: slideInUp 0.6s ease-out 0.1s both;" class="animate-slide-up delay-1">
                    <div style="font-size: 32px; margin-bottom: 16px;">🔐</div>
                    <h3 style="margin-bottom: 12px; font-size: 18px;">Безопасная аутентификация</h3>
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Защищённая регистрация и вход с хешированием паролей</p>
                </div>

                <div class="card" style="animation: slideInUp 0.6s ease-out 0.2s both;" class="animate-slide-up delay-2">
                    <div style="font-size: 32px; margin-bottom: 16px;">📦</div>
                    <h3 style="margin-bottom: 12px; font-size: 18px;">Управление репозиториями</h3>
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Создавайте и управляйте проектами с поддержкой публичных и приватных репозиториев</p>
                </div>

                <div class="card" style="animation: slideInUp 0.6s ease-out 0.3s both;" class="animate-slide-up delay-3">
                    <div style="font-size: 32px; margin-bottom: 16px;">📄</div>
                    <h3 style="margin-bottom: 12px; font-size: 18px;">Загрузка файлов</h3>
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Загружайте и организуйте файлы проекта с поддержкой различных форматов</p>
                </div>

                <div class="card" style="animation: slideInUp 0.6s ease-out 0.4s both;" class="animate-slide-up delay-4">
                    <div style="font-size: 32px; margin-bottom: 16px;">💻</div>
                    <h3 style="margin-bottom: 12px; font-size: 18px;">Просмотр кода</h3>
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Красивый просмотр кода с подсветкой синтаксиса как в GitHub</p>
                </div>

                <div class="card" style="animation: slideInUp 0.6s ease-out 0.5s both;" class="animate-slide-up delay-5">
                    <div style="font-size: 32px; margin-bottom: 16px;">✨</div>
                    <h3 style="margin-bottom: 12px; font-size: 18px;">Удобный дизайн</h3>
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Современный дизайн с плавными анимациями на каждый элемент</p>
                </div>

                <div class="card" style="animation: slideInUp 0.6s ease-out 0.6s both;" class="animate-slide-up delay-5">
                    <div style="font-size: 32px; margin-bottom: 16px;">🚀</div>
                    <h3 style="margin-bottom: 12px; font-size: 18px;">Производительность</h3>
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Оптимизированный код и быстрая работа с базой данных</p>
                </div>
            </div>
        </div>



        <div style="margin-top: 120px;">
            <h2 style="font-size: 40px; font-weight: 700; text-align: center; margin-bottom: 60px; animation: slideInUp 0.8s ease-out;" class="animate-slide-up">
                Последние публичные репозитории
            </h2>

            <?php if (!empty($publicRepos)): ?>
                <div class="grid-3">
                    <?php foreach ($publicRepos as $index => $repo): ?>
                        <a href="/public/repository.php?id=<?php echo $repo['id']; ?>" style="text-decoration: none; color: inherit; display: block; animation: slideInUp 0.6s ease-out <?php echo ($index * 0.1); ?>s both;" class="card repo-card">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                                <div>
                                    <h3 style="margin: 0; font-size: 18px; font-weight: 600;"><?php echo htmlspecialchars($repo['name']); ?></h3>
                                    <p style="margin: 4px 0 0 0; color: var(--text-secondary); font-size: 14px;">@<?php echo htmlspecialchars($repo['username']); ?></p>
                                </div>
                                <div style="background: rgba(255, 255, 255, 0.1); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; color: var(--accent);">
                                    🔓 Public
                                </div>
                            </div>

                            <?php if ($repo['description']): ?>
                                <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.5; margin: 0 0 16px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo htmlspecialchars($repo['description']); ?>
                                </p>
                            <?php endif; ?>

                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-secondary);">
                                <span><?php echo htmlspecialchars($repo['language'] ?? 'Code'); ?></span>
                                <span><?php echo date('d.m.Y', strtotime($repo['created_at'])); ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card" style="text-align: center; padding: 60px 32px;">
                    <p style="color: var(--text-secondary); font-size: 16px;">
                        Пока нет публичных репозиториев. Будьте первым! 🚀
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <div id="pricing" style="margin-top: 120px; text-align: center;">
            <h2 style="font-size: 40px; font-weight: 700; margin-bottom: 24px; animation: slideInUp 0.8s ease-out;" class="animate-slide-up">
                О платформе
            </h2>
            <p style="font-size: 16px; color: var(--text-secondary); max-width: 600px; margin: 0 auto; line-height: 1.8; animation: slideInUp 0.8s ease-out 0.1s both;" class="animate-slide-up delay-1">
                GitHub Clone - это полнофункциональная платформа для управления вашими проектами. Она разработана с использованием чистого, оптимизированного PHP кода и современного фронтенда с современным дизайном. Платформа поддерживает аутентификацию, управление репозиториями, загрузку файлов и красивый просмотр кода с подсветкой синтаксиса.
            </p>
        </div>

        <div style="text-align: center; margin-top: 80px; padding: 40px 0;">
            <p style="color: var(--text-secondary); font-size: 14px;">
                © 2024 GitHub Clone. Все права защищены.
            </p>
        </div>
    </div>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                if (this.getAttribute('href') !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });
    </script>
</body>
</html>
