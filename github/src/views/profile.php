<?php
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../models/User.php';

Session::start();

if (!Session::isAuthenticated()) {
    header('Location: /public/login.php');
    exit;
}

$userModel = new User();
$user = $userModel->findById(Session::getUserId());
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - GitHub Clone</title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link rel="stylesheet" href="/public/css/animations.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="/public/index.php" class="logo">
                <svg viewBox="0 0 16 16" fill="currentColor">
                    <path d="M8 0c4.42 0 8 3.58 8 8a8.013 8.013 0 0 1-5.45 7.59c-.4.08-.55-.17-.55-.38 0-.27.01-1.13.01-2.2 0-.75-.25-1.23-.54-1.48 1.78-.2 3.65-.88 3.65-3.95 0-.88-.31-1.59-.82-2.15.08-.2.36-1.02-.08-2.12 0 0-.67-.22-2.2.82-.64-.18-1.32-.27-2-.27-.68 0-1.36.09-2 .27-1.53-1.03-2.2-.82-2.2-.82-.44 1.1-.16 1.92-.08 2.12-.51.56-.82 1.28-.82 2.15 0 3.06 1.86 3.75 3.64 3.95-.23.2-.44.55-.51 1.07-.46.21-1.61.55-2.33-.66-.15-.25-.6-.86-1.23-.85-.67.02-.27.38.01.53.34.19.73.9.82 1.13.16.39.55 1.04 1.56 1.04.21 0 .63-.04 1.04-.07 0 .67.01 1.3.01 1.49 0 .21-.15.45-.55.38A7.995 7.995 0 0 1 0 8c0-4.42 3.58-8 8-8Z"></path>
                </svg>
                GitHub Clone
            </a>

            <ul class="nav-links">
                <li><a href="/public/index.php">← На главную</a></li>
                <li><a href="/public/dashboard.php">Мои репозитории</a></li>
            </ul>

            <div class="user-menu" style="position: relative;">
                <div class="avatar" onclick="toggleDropdown()"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></div>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a class="dropdown-item" href="/public/profile.php"><?php echo htmlspecialchars($user['username']); ?></a>
                    <a class="dropdown-item" href="#" onclick="logout(); return false;">Выход</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div style="max-width: 800px; margin: 60px auto;">
            <div class="card">
                <div style="display: flex; gap: 24px; align-items: flex-start; margin-bottom: 32px;">
                    <div style="width: 120px; height: 120px; border-radius: 12px; background: linear-gradient(135deg, var(--accent), #4a9eff); display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: bold; flex-shrink: 0;">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <div style="flex: 1;">
                        <h1 style="font-size: 32px; margin: 0 0 8px 0;"><?php echo htmlspecialchars($user['username']); ?></h1>
                        <p style="color: var(--text-secondary); margin: 0 0 12px 0;">📧 <?php echo htmlspecialchars($user['email']); ?></p>
                        <div class="profile-buttons" style="display: flex; gap: 12px;">
                            <a href="/public/dashboard.php" class="glass-button">Мои репозитории</a>
                            <button class="glass-button" onclick="alert('Редактирование профиля скоро будет доступно')">Редактировать профиль</button>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border); padding-top: 24px;">
                    <h2 style="margin-top: 0; margin-bottom: 16px;">О пользователе</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                        <div style="padding: 12px; background: var(--tertiary); border-radius: 8px;">
                            <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">Дата присоединения</div>
                            <div style="font-weight: 600;"><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></div>
                        </div>
                        <div style="padding: 12px; background: var(--tertiary); border-radius: 8px;">
                            <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">Последнее обновление</div>
                            <div style="font-weight: 600;"><?php echo date('d.m.Y', strtotime($user['updated_at'])); ?></div>
                        </div>
                    </div>
                </div>

                <?php if ($user['bio']): ?>
                <div style="border-top: 1px solid var(--border); padding-top: 24px; margin-top: 24px;">
                    <h3 style="margin: 0 0 12px 0;">Биография</h3>
                    <p style="color: var(--text-secondary);"><?php echo htmlspecialchars($user['bio']); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('active');
        }

        function logout() {
            fetch('/src/controllers/AuthController.php?action=logout', { method: 'POST' })
                .then(() => { window.location.href = '/public/login.php'; });
        }
    </script>
</body>
</html>
