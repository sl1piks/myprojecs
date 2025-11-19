<?php
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../models/Repository.php';
require_once __DIR__ . '/../models/RepositoryFile.php';
require_once __DIR__ . '/../models/User.php';

Session::start();

$repo_id = $_GET['id'] ?? null;

if (!$repo_id) {
    header('Location: /public/dashboard.php');
    exit;
}

$repoModel = new Repository();
$fileModel = new RepositoryFile();
$userModel = new User();

$repo = $repoModel->getById($repo_id);

if (!$repo) {
    header('HTTP/1.0 404 Not Found');
    exit('Repository not found');
}

if (!$repo['is_public'] && (!Session::isAuthenticated() || $repo['user_id'] != Session::getUserId())) {
    header('HTTP/1.0 403 Forbidden');
    exit('Access denied');
}

$owner = $userModel->findById($repo['user_id']);
$files = $fileModel->getByRepository($repo_id);
$isOwner = Session::isAuthenticated() && $repo['user_id'] == Session::getUserId();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($repo['name']); ?> - GitHub Clone</title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link rel="stylesheet" href="/public/css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/atom-one-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/highlight.min.js"></script>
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

            <?php if (Session::isAuthenticated()): ?>
            <div class="user-menu" style="position: relative;">
                <div class="avatar" onclick="toggleDropdown()"><?php echo strtoupper(substr(Session::get('username'), 0, 1)); ?></div>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a class="dropdown-item" href="/public/dashboard.php">Профиль</a>
                    <a class="dropdown-item" href="#" onclick="logout(); return false;">Выход</a>
                </div>
            </div>
            <?php else: ?>
            <div>
                <a href="/public/login.php" class="glass-button">Войти</a>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <div class="main-content" style="margin-top: 40px;">
            <div class="sidebar">
                <div class="sidebar-section">
                    <h3 class="sidebar-title">О репозитории</h3>
                    <div style="font-size: 12px; line-height: 1.6;">
                        <div style="margin-bottom: 8px;">
                            <span style="color: var(--text-secondary);">Владелец:</span>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($owner['username']); ?></div>
                        </div>
                        <div style="margin-bottom: 8px;">
                            <span style="color: var(--text-secondary);">Видимость:</span>
                            <div><?php echo $repo['is_public'] ? '🌐 Публичный' : '🔒 Приватный'; ?></div>
                        </div>
                        <div>
                            <span style="color: var(--text-secondary);">Файлов:</span>
                            <div id="filesCount"><?php echo count($files); ?></div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Навигация</h3>
                    <a href="/public/dashboard.php" class="sidebar-link">← Вернуться</a>
                </div>
            </div>

            <div class="content">
                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <div>
                            <h1 style="font-size: 32px; margin: 0; margin-bottom: 8px;" title="<?php echo htmlspecialchars($repo['name']); ?>"><?php echo htmlspecialchars($repo['name']); ?></h1>
                            <p style="color: var(--text-secondary); margin: 0;"><?php echo htmlspecialchars($repo['description'] ?: 'Нет описания'); ?></p>
                        </div>
                        <?php if ($isOwner): ?>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <button class="glass-button" onclick="showUploadModal()">📤 Загрузить файл</button>
                            <?php if ($repo['is_public'] || $isOwner): ?>
                                <a href="/src/controllers/FileController.php?action=downloadAll&repository_id=<?php echo $repo_id; ?>" class="glass-button">⬇️ Скачать все</a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <h2 style="margin-bottom: 16px;">Файлы</h2>
                    <div id="filesContainer" style="display: flex; flex-direction: column; gap: 12px;">
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <?php if (count($files) === 0): ?>
                                <p>В этом репозитории нет файлов.</p>
                            <?php else: ?>
                                <p>Загрузка файлов...</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="uploadModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 2000;">
        <div class="glass-container modal-content" style="width: 100%; max-width: 500px; padding: 40px; margin: 20px;">
            <h2 style="margin-bottom: 24px;">Загрузить файл</h2>

            <form id="uploadForm" style="display: flex; flex-direction: column; gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">Путь (например: src/index.php)</label>
                    <input type="text" id="filePath" class="glass-input" placeholder="src/index.php" required>
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-secondary);">📤 Выберите файл</label>
                        <div class="file-input-wrapper">
                        <input type="file" id="fileInput" multiple required onchange="updateFilePath()">
                        <label for="fileInput" class="file-input-label">
                            <span class="file-input-icon">📁</span>
                            <span>Нажмите или перетащите файл сюда</span>
                        </label>
                        <div id="fileNameDisplay" style="display: none;" class="file-name-display"></div>
                    </div>
                </div>

                <div id="uploadErrorContainer" style="display: none; padding: 12px; background: rgba(248, 81, 73, 0.1); border: 1px solid rgba(248, 81, 73, 0.3); border-radius: 6px; color: var(--danger); font-size: 14px;"></div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="glass-button" onclick="hideUploadModal()">Отмена</button>
                    <button type="submit" class="glass-button glass-button-primary">Загрузить</button>
                </div>
            </form>
        </div>
    </div>

    <div id="fileViewerModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 2000; overflow: auto;">
        <div style="padding: 40px;">
            <div class="glass-container modal-content" style="max-width: 1000px; margin: 0 auto;">
                <div style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 id="viewerFileName" style="margin: 0;"></h2>
                        <p id="viewerFilePath" style="margin: 0; color: var(--text-secondary); font-size: 12px;"></p>
                    </div>
                    <button style="background: none; border: none; color: var(--text-secondary); font-size: 24px; cursor: pointer;" onclick="hideFileViewer()">✕</button>
                </div>
                <pre style="margin: 0; padding: 24px; overflow: auto; background: var(--primary);"><code id="codeContent"></code></pre>
            </div>
        </div>
    </div>

    <!-- Модальное окно подтверждения удаления файла -->
    <div id="deleteFileModal" class="modal" style="display: none;">
        <div class="glass-container modal-content" style="max-width: 400px; padding: 32px; text-align: center;">
            <h2 style="margin-bottom: 16px;">Удалить файл?</h2>
            <p id="deleteFileName" style="color: var(--danger); font-weight: 600; margin-bottom: 24px;"></p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button class="glass-button" onclick="hideDeleteFileModal()">Отмена</button>
                <button class="glass-button glass-button-danger" id="confirmDeleteFileBtn">Удалить</button>
            </div>
        </div>
    </div>

    <div id="successMessage" style="position: fixed; top: 20px; right: 20px; display: none; background: rgba(63, 185, 80, 0.2); border: 1px solid rgba(63, 185, 80, 0.5); border-radius: 8px; padding: 16px; color: #3fb950; z-index: 2001;" class="animate-slide-down"></div>

    <script>
        const repoId = <?php echo $repo_id; ?>;
        const isOwner = <?php echo $isOwner ? 'true' : 'false'; ?>;

        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            if (menu) menu.classList.toggle('active');
        }

        function showUploadModal() {
            const modal = document.getElementById('uploadModal');
            modal.style.display = 'flex';
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function hideUploadModal() {
            const modal = document.getElementById('uploadModal');
            modal.classList.remove('show');
            modal.addEventListener('transitionend', function te(e) {
                if (e.propertyName === 'opacity') {
                    modal.style.display = 'none';
                    modal.removeEventListener('transitionend', te);
                }
            });
            document.getElementById('uploadForm').reset();
            document.getElementById('uploadErrorContainer').style.display = 'none';
            document.getElementById('fileNameDisplay').style.display = 'none';
        }

        function updateFilePath() {
            const fileInput = document.getElementById('fileInput');
            const filePathInput = document.getElementById('filePath');
            const fileNameDisplay = document.getElementById('fileNameDisplay');
            
            if (fileInput.files.length > 0) {
                if (fileInput.files.length === 1) {
                    const f = fileInput.files[0];
                    const fileSize = (f.size / 1024).toFixed(2);
                    fileNameDisplay.textContent = `✓ ${f.name} (${fileSize} KB)`;
                    if (!filePathInput.value) filePathInput.value = f.name;
                } else {
                    const names = Array.from(fileInput.files).map(f => f.name).join(', ');
                    fileNameDisplay.textContent = `✓ ${fileInput.files.length} файлов: ${names}`;
                    if (!filePathInput.value) filePathInput.value = fileInput.files[0].name;
                }
                fileNameDisplay.style.display = 'block';
            } else {
                fileNameDisplay.style.display = 'none';
            }
        }

        function setupDragAndDrop() {
            const fileInput = document.getElementById('fileInput');
            const fileLabel = document.querySelector('.file-input-label');
            
            if (!fileLabel) return;
            
            fileLabel.addEventListener('dragover', (e) => {
                e.preventDefault();
                fileLabel.classList.add('dragover');
            });
            
            fileLabel.addEventListener('dragleave', () => {
                fileLabel.classList.remove('dragover');
            });
            
            fileLabel.addEventListener('drop', (e) => {
                e.preventDefault();
                fileLabel.classList.remove('dragover');
                fileInput.files = e.dataTransfer.files;
                updateFilePath();
            });
        }

        function showFileViewer(file) {
            document.getElementById('viewerFileName').textContent = file.file_name;
            document.getElementById('viewerFilePath').textContent = file.file_path;
            
            const textExtensions = ['php', 'js', 'json', 'html', 'css', 'py', 'java', 'cpp', 'c', 'sql', 'txt', 'md', 'xml', 'yml', 'yaml'];
            const isTextFile = textExtensions.includes(file.file_type);
            
            if (!isTextFile || !file.content) {
                document.getElementById('codeContent').textContent = '📄 Binary file or empty content - cannot be displayed';
                document.getElementById('codeContent').className = 'plaintext';
            } else {
                document.getElementById('codeContent').textContent = file.content;
                document.getElementById('codeContent').className = 'language-' + (file.file_type || 'plaintext');
                hljs.highlightElement(document.getElementById('codeContent'));
            }
            
            const fv = document.getElementById('fileViewerModal');
            fv.style.display = 'flex';
            requestAnimationFrame(() => fv.classList.add('show'));
        }

        function hideFileViewer() {
            const fv = document.getElementById('fileViewerModal');
            fv.classList.remove('show');
            fv.addEventListener('transitionend', function te(e) {
                if (e.propertyName === 'opacity') {
                    fv.style.display = 'none';
                    fv.removeEventListener('transitionend', te);
                }
            });
        }

        document.getElementById('uploadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const errorContainer = document.getElementById('uploadErrorContainer');
            errorContainer.style.display = 'none';

            const files = document.getElementById('fileInput').files;
            const filePath = document.getElementById('filePath').value;

            if (!files || files.length === 0) {
                errorContainer.style.display = 'block';
                errorContainer.textContent = 'Выберите хотя бы один файл';
                return;
            }

            const formData = new FormData();
            for (let i = 0; i < files.length; i++) {
                // append as array so PHP receives multiple files in $_FILES['file']
                formData.append('file[]', files[i]);
            }
            formData.append('repository_id', repoId);
            formData.append('file_path', filePath);

            try {
                const response = await fetch('/src/controllers/FileController.php?action=upload', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                console.log('Upload response:', data);

                if (data.success) {
                    hideUploadModal();
                    loadFiles();
                    // сообщение: если пришли результаты по файлам, покажем краткое
                    if (Array.isArray(data.data)) {
                        const ok = data.data.filter(r => r.success).length;
                        showSuccessMessage(`Загружено ${ok} из ${data.data.length} файла(ов)`);
                    } else {
                        showSuccessMessage('Файлы успешно загружены');
                    }
                } else {
                    errorContainer.style.display = 'block';
                    errorContainer.textContent = data.message || 'Ошибка загрузки';
                }
            } catch (error) {
                console.error('Upload error:', error);
                errorContainer.style.display = 'block';
                errorContainer.textContent = 'Ошибка сервера: ' + error.message;
            }
        });

        async function loadFiles() {
            try {
                console.log('Loading files for repo:', repoId);
                const response = await fetch(`/src/controllers/FileController.php?action=getList&repository_id=${repoId}`);
                
                console.log('Response status:', response.status, response.statusText);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const text = await response.text();
                console.log('Raw response text:', text);
                
                if (!text || text.trim() === '') {
                    console.error('Empty response from server');
                    document.getElementById('filesContainer').innerHTML = '<div style="text-align: center; padding: 20px; color: var(--text-secondary);">Ошибка: пустой ответ сервера</div>';
                    return;
                }
                
                const data = JSON.parse(text);
                console.log('Parsed response:', data);

                if (data.success) {
                    const container = document.getElementById('filesContainer');
                    container.innerHTML = '';

                    if (!data.data || data.data.length === 0) {
                        container.innerHTML = '<div style="text-align: center; padding: 20px; color: var(--text-secondary);">Нет файлов</div>';
                        document.getElementById('filesCount').textContent = '0';
                        return;
                    }

                    // Обновляем количество файлов в sidebar
                    document.getElementById('filesCount').textContent = data.data.length;

                    data.data.forEach((file, index) => {
                        const div = document.createElement('div');
                        div.className = 'file-tree-item';
                        div.style.animationDelay = `${index * 0.05}s`;
                        div.innerHTML = `
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: var(--tertiary); border-radius: 6px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='var(--border)'" onmouseout="this.style.background='var(--tertiary)'">
                                <div style="flex: 1; cursor: pointer;" onclick="viewFile(${file.id})">
                                    <div style="font-weight: 500;">${escapeHtml(file.file_name)}</div>
                                    <div style="font-size: 12px; color: var(--text-secondary);">${escapeHtml(file.file_path)} · ${formatFileSize(file.file_size)}</div>
                                </div>
                                ${ (file.content || file.has_disk) ? `<a class="glass-button" href="/src/controllers/FileController.php?action=download&id=${file.id}" style="margin-left:8px;">Скачать</a>` : '' }
                                ${isOwner ? `<button class="glass-button glass-button-danger" onclick="showDeleteFileModal(${file.id}, '${escapeHtml(file.file_name)}'); return false;" style="margin-left: 8px;">Удалить</button>` : ''}
                            </div>
                        `;
                        container.appendChild(div);
                    });
                } else {
                    console.error('Response error:', data.message);
                    document.getElementById('filesContainer').innerHTML = '<div style="text-align: center; padding: 20px; color: var(--text-secondary);">Ошибка: ' + escapeHtml(data.message) + '</div>';
                }
            } catch (error) {
                console.error('Error loading files:', error);
                document.getElementById('filesContainer').innerHTML = '<div style="text-align: center; padding: 20px; color: var(--text-secondary);">Ошибка загрузки файлов</div>';
            }
        }

        async function viewFile(fileId) {
            try {
                const response = await fetch(`/src/controllers/FileController.php?action=getContent&id=${fileId}`);
                const data = await response.json();

                if (data.success) {
                    showFileViewer(data.data);
                }
            } catch (error) {
                alert('Ошибка загрузки файла');
            }
        }

        let fileToDelete = null;

        function showDeleteFileModal(fileId, fileName) {
            fileToDelete = fileId;
            document.getElementById('deleteFileName').textContent = fileName;
            const modal = document.getElementById('deleteFileModal');
            modal.style.display = 'flex';
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function hideDeleteFileModal() {
            const modal = document.getElementById('deleteFileModal');
            modal.classList.remove('show');
            modal.addEventListener('transitionend', function te(e) {
                if (e.propertyName === 'opacity') {
                    modal.style.display = 'none';
                    modal.removeEventListener('transitionend', te);
                }
            });
            fileToDelete = null;
        }

        document.getElementById('confirmDeleteFileBtn').onclick = async function() {
            if (!fileToDelete) return;
            try {
                const response = await fetch('/src/controllers/FileController.php?action=delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: fileToDelete })
                });

                const data = await response.json();

                if (data.success) {
                    hideDeleteFileModal();
                    loadFiles();
                    showSuccessMessage('Файл удалён');
                } else {
                    alert('Ошибка: ' + data.message);
                }
            } catch (error) {
                alert('Ошибка сервера');
            }
        };

        function logout() {
            fetch('/src/controllers/AuthController.php?action=logout', { method: 'POST' })
                .then(() => { window.location.href = '/public/login.php'; });
        }

        function showSuccessMessage(message) {
            const container = document.getElementById('successMessage');
            container.textContent = message;
            container.style.display = 'block';
            setTimeout(() => { container.style.display = 'none'; }, 3000);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
        }

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadFiles();
            setupDragAndDrop();
        });
    </script>
</body>
</html>
