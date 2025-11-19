<?php
require_once __DIR__ . '/../../utils/Session.php';
Session::start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - GitHub Clone</title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link rel="stylesheet" href="/public/css/animations.css">
</head>
<body>
    <div style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;">
        <div class="glass-container" style="width: 100%; max-width: 450px; padding: 40px;">
            <h1 style="text-align: center; margin-bottom: 8px; font-size: 28px;" class="animate-slide-down">
                Создать аккаунт
            </h1>
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 32px;" class="animate-slide-down delay-1">
                Присоединитесь к сообществу разработчиков
            </p>

            <p style="text-align: center; margin-top: 8px; animation: slideInDown 0.5s ease-out 0.1s both;" class="animate-slide-down delay-2">
                <a href="/public/index.php" style="color: var(--accent); text-decoration: none;">← На главную</a>
            </p>

            <form id="registerForm" style="display: flex; flex-direction: column; gap: 16px;">
                <div style="animation: slideInUp 0.5s ease-out 0.1s both;">
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Email</label>
                    <input type="email" id="email" name="email" class="glass-input" placeholder="your@email.com" required>
                </div>

                <div style="animation: slideInUp 0.5s ease-out 0.15s both;">
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Имя пользователя</label>
                    <input type="text" id="username" name="username" class="glass-input" placeholder="username" required>
                </div>

                <div style="animation: slideInUp 0.5s ease-out 0.2s both;">
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Пароль</label>
                    <input type="password" id="password" name="password" class="glass-input" placeholder="••••••••" required>
                </div>

                <div style="animation: slideInUp 0.5s ease-out 0.25s both;">
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Подтверждение пароля</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="glass-input" placeholder="••••••••" required>
                </div>

                <div id="errorContainer" style="display: none; padding: 12px; background: rgba(248, 81, 73, 0.1); border: 1px solid rgba(248, 81, 73, 0.3); border-radius: 6px; color: var(--danger); font-size: 14px;" class="animate-slide-down"></div>

                <button type="submit" class="glass-button glass-button-primary" style="animation: slideInUp 0.5s ease-out 0.3s both; margin-top: 8px;">
                    <span id="buttonText">Зарегистрироваться</span>
                    <span id="buttonSpinner" style="display: none; animation: rotate 1s linear infinite;">⊙</span>
                </button>
            </form>

            <p style="text-align: center; margin-top: 24px; color: var(--text-secondary); font-size: 14px;" class="animate-slide-up delay-4">
                Уже есть аккаунт?
                <a href="/public/login.php" style="color: var(--accent); text-decoration: none; transition: color 0.2s;">
                    Войти
                </a>
            </p>
        </div>
    </div>

    <script>
        const registerForm = document.getElementById('registerForm');
        const errorContainer = document.getElementById('errorContainer');
        const buttonText = document.getElementById('buttonText');
        const buttonSpinner = document.getElementById('buttonSpinner');

        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorContainer.style.display = 'none';
            buttonText.style.display = 'none';
            buttonSpinner.style.display = 'inline';

            const email = document.getElementById('email').value;
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const password_confirm = document.getElementById('password_confirm').value;

            try {
                const response = await fetch('/src/controllers/AuthController.php?action=register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ email, username, password, password_confirm })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = '/public/login.php';
                } else {
                    errorContainer.style.display = 'block';
                    errorContainer.textContent = data.message;
                }
            } catch (error) {
                errorContainer.style.display = 'block';
                errorContainer.textContent = 'Ошибка сервера';
            } finally {
                buttonText.style.display = 'inline';
                buttonSpinner.style.display = 'none';
            }
        });
    </script>
</body>
</html>
