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
    <title>Dashboard - GitHub Clone</title>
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

            <div class="user-menu" style="position: relative; display: flex; align-items: center; gap: 12px;">
                <img src="<?php echo htmlspecialchars($user['avatar_url']); ?>" class="navbar-avatar" style="width: 36px; height: 36px; border-radius: 50%; cursor: pointer;" onclick="toggleDropdown()" title="Профиль">
                <div class="avatar" onclick="toggleDropdown()" style="display: none;"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></div>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a class="dropdown-item" href="/public/profile.php"><?php echo htmlspecialchars($user['username']); ?></a>
                    <a class="dropdown-item" href="#" onclick="logout(); return false;">Выход</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="main-content" style="margin-top: 40px;">
            <div class="sidebar">
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Профиль</h3>
                    <div class="sidebar-item" style="display: none;">
                        <img src="<?php echo htmlspecialchars($user['avatar_url']); ?>" style="width: 100%; border-radius: 8px; margin-bottom: 12px;">
                        <div style="font-weight: 600;"><?php echo htmlspecialchars($user['username']); ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Быстрые ссылки</h3>
                    <a href="#" class="sidebar-link active">Мои репозитории</a>
                    <a href="#" class="sidebar-link">Звёздные</a>
                    <a href="#" class="sidebar-link">Мои вопросы</a>
                </div>
            </div>

            <div class="content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h2 style="font-size: 28px; font-weight: 700;">Мои репозитории</h2>
                    <button class="glass-button glass-button-primary" onclick="showCreateRepoModal()">+ Новый репозиторий</button>
                </div>

                <div id="repositoriesContainer" class="grid-2">
                    <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                        <p style="font-size: 14px;">Загрузка репозиториев...</p>
                    </div>
                </div>

                <!-- Модальное окно подтверждения удаления репозитория -->
                <div id="deleteRepoModal" class="modal" style="display: none;">
                    <div class="glass-container modal-content" style="max-width: 400px; padding: 32px; text-align: center;">
                        <h2 style="margin-bottom: 16px;">Удалить репозиторий?</h2>
                        <p id="deleteRepoName" style="color: var(--danger); font-weight: 600; margin-bottom: 24px;"></p>
                        <div style="display: flex; gap: 12px; justify-content: center;">
                            <button class="glass-button" onclick="hideDeleteRepoModal()">Отмена</button>
                            <button class="glass-button glass-button-danger" id="confirmDeleteRepoBtn">Удалить</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="createRepoModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 2000;">
        <div class="glass-container modal-content" style="width: 100%; max-width: 500px; padding: 40px; margin: 20px;">
            <h2 style="margin-bottom: 24px;">Создать новый репозиторий</h2>

            <form id="createRepoForm" style="display: flex; flex-direction: column; gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Имя репозитория</label>
                    <input type="text" id="repoName" class="glass-input" placeholder="my-awesome-project" required>
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Описание (необязательно)</label>
                    <textarea id="repoDescription" class="glass-input" placeholder="Краткое описание проекта" style="resize: vertical; min-height: 100px;"></textarea>
                </div>

                <div>
                    <label style="display: block; margin-bottom: 12px; font-size: 14px; color: var(--text-secondary);">Видимость репозитория</label>
                    <div class="visibility-toggle">
                        <input type="radio" name="visibility" value="1" class="visibility-option" id="public-radio" checked>
                        <label for="public-radio" class="visibility-label">🌐 Публичный</label>

                        <input type="radio" name="visibility" value="2" class="visibility-option" id="friends-radio">
                        <label for="friends-radio" class="visibility-label">👥 Для друзей</label>

                        <input type="radio" name="visibility" value="0" class="visibility-option" id="private-radio">
                        <label for="private-radio" class="visibility-label">🔒 Приватный</label>
                    </div>
                </div>

                <div id="repoErrorContainer" style="display: none; padding: 12px; background: rgba(248, 81, 73, 0.1); border: 1px solid rgba(248, 81, 73, 0.3); border-radius: 6px; color: var(--danger); font-size: 14px;"></div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="glass-button" onclick="hideCreateRepoModal()">Отмена</button>
                    <button type="submit" class="glass-button glass-button-primary">Создать репозиторий</button>
                </div>
            </form>
        </div>
    </div>

    <div id="successMessage" style="position: fixed; top: 20px; right: 20px; display: none; background: rgba(63, 185, 80, 0.2); border: 1px solid rgba(63, 185, 80, 0.5); border-radius: 8px; padding: 16px; color: #3fb950; z-index: 2001;" class="animate-slide-down"></div>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('active');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('dropdownMenu');
            const userMenu = document.querySelector('.user-menu');
            if (!userMenu.contains(event.target) && menu.classList.contains('active')) {
                menu.classList.remove('active');
            }
        });

        function showCreateRepoModal() {
            const modal = document.getElementById('createRepoModal');
            modal.style.display = 'flex';
            // allow next tick so transition applies
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function hideCreateRepoModal() {
            const modal = document.getElementById('createRepoModal');
            modal.classList.remove('show');
            // wait for transition to finish before hiding
            modal.addEventListener('transitionend', function te(e) {
                if (e.propertyName === 'opacity') {
                    modal.style.display = 'none';
                    modal.removeEventListener('transitionend', te);
                }
            });
            document.getElementById('createRepoForm').reset();
            document.getElementById('repoErrorContainer').style.display = 'none';
        }

        document.getElementById('createRepoForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const errorContainer = document.getElementById('repoErrorContainer');
            errorContainer.style.display = 'none';

            const name = document.getElementById('repoName').value;
            const description = document.getElementById('repoDescription').value;
            const is_public = document.querySelector('input[name="visibility"]:checked').value === '1';

            try {
                const response = await fetch('/src/controllers/RepositoryController.php?action=create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ name, description, is_public })
                });

                const data = await response.json();

                if (data.success) {
                    hideCreateRepoModal();
                    loadRepositories();
                    showSuccessMessage('Репозиторий успешно создан');
                } else {
                    errorContainer.style.display = 'block';
                    errorContainer.textContent = data.message;
                }
            } catch (error) {
                errorContainer.style.display = 'block';
                errorContainer.textContent = 'Ошибка сервера';
            }
        });

        async function loadRepositories() {
            try {
                const response = await fetch('/src/controllers/RepositoryController.php?action=getList');
                const data = await response.json();

                if (data.success) {
                    const container = document.getElementById('repositoriesContainer');
                    container.innerHTML = '';

                    if (data.data.length === 0) {
                        container.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-secondary);"><p>Нет репозиториев. <a href="#" onclick="showCreateRepoModal(); return false;" style="color: var(--accent);">Создайте первый</a></p></div>';
                        return;
                    }

                    data.data.forEach((repo, index) => {
                        const div = document.createElement('div');
                        div.className = 'card repo-item';
                        div.style.animationDelay = `${index * 0.1}s`;
                        div.innerHTML = `
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title" title="${escapeHtml(repo.name)}">${escapeHtml(repo.name)}</h3>
                                    <p class="card-subtitle">${repo.is_public ? '🌐' : '🔒'}</p>
                                </div>
                                <div style="display: flex; gap: 8px;">
                                    <button class="glass-button" onclick="openRepository(${repo.id})">Открыть</button>
                                    <button class="glass-button glass-button-danger" onclick="showDeleteRepoModal(${repo.id}, '${escapeHtml(repo.name)}')">Удалить</button>
                                </div>
                            </div>
                            <p style="color: var(--text-secondary); font-size: 14px;">${escapeHtml(repo.description || 'Без описания')}</p>
                        `;
                        container.appendChild(div);
                    });
                }
            } catch (error) {
                console.error('Error loading repositories:', error);
            }
        }

        function openRepository(repoId) {
            window.location.href = `/public/repository.php?id=${repoId}`;
        }


        let repoToDelete = null;
        function showDeleteRepoModal(repoId, repoName) {
            repoToDelete = repoId;
            document.getElementById('deleteRepoName').textContent = repoName;
            const modal = document.getElementById('deleteRepoModal');
            modal.style.display = 'flex';
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function hideDeleteRepoModal() {
            const modal = document.getElementById('deleteRepoModal');
            modal.classList.remove('show');
            modal.addEventListener('transitionend', function te(e) {
                if (e.propertyName === 'opacity') {
                    modal.style.display = 'none';
                    modal.removeEventListener('transitionend', te);
                }
            });
            repoToDelete = null;
        }

        document.getElementById('confirmDeleteRepoBtn').onclick = async function() {
            if (!repoToDelete) return;
            try {
                const response = await fetch('/src/controllers/RepositoryController.php?action=delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: repoToDelete })
                });
                const data = await response.json();
                if (data.success) {
                    hideDeleteRepoModal();
                    loadRepositories();
                    showSuccessMessage('Репозиторий удалён');
                } else {
                    alert('Ошибка: ' + data.message);
                }
            } catch (error) {
                alert('Ошибка сервера');
            }
        };

        function logout() {
            fetch('/src/controllers/AuthController.php?action=logout', { method: 'POST' })
                .then(() => {
                    window.location.href = '/public/login.php';
                });
        }

        function showSuccessMessage(message) {
            const container = document.getElementById('successMessage');
            container.textContent = message;
            container.style.display = 'block';
            setTimeout(() => {
                container.style.display = 'none';
            }, 3000);
        }

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        document.addEventListener('DOMContentLoaded', loadRepositories);
    </script>
</body>
</html>
