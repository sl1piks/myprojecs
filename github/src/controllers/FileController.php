<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Repository.php';
require_once __DIR__ . '/../models/RepositoryFile.php';
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../utils/Response.php';

class FileController {
    private $repository;
    private $file;
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        if (!$this->db) {
            throw new Exception('Database connection failed');
        }
        $this->repository = new Repository($this->db);
        $this->file = new RepositoryFile($this->db);
        Session::start();
    }

    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
            return;
        }

        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
            return;
        }

        if (!isset($_FILES['file']) || !isset($_POST['repository_id']) || !isset($_POST['file_path'])) {
            Response::error('File, repository_id, and file_path are required', null, 422);
            return;
        }

        $repo_id = $_POST['repository_id'];
        $repo = $this->repository->getById($repo_id);

        if (!$repo || $repo['user_id'] != Session::getUserId()) {
            Response::error('Access denied', null, 403);
            return;
        }

        $uploaded = $_FILES['file'];
        $file_path = $_POST['file_path'];

        $text_extensions = ['php', 'js', 'json', 'html', 'css', 'py', 'java', 'cpp', 'c', 'sql', 'txt', 'md', 'xml', 'yml', 'yaml'];

        $results = [];

        // Support multiple files (file[]) or single file upload
        if (is_array($uploaded['name'])) {
            $count = count($uploaded['name']);
            for ($i = 0; $i < $count; $i++) {
                $name = $uploaded['name'][$i];
                $tmp = $uploaded['tmp_name'][$i];
                $error = $uploaded['error'][$i];
                $size = $uploaded['size'][$i];

                if ($error !== UPLOAD_ERR_OK) {
                    $results[] = ['file' => $name, 'success' => false, 'message' => 'Upload error code: ' . $error];
                    continue;
                }

                if ($size > 10 * 1024 * 1024) { // allow up to 10MB per file
                    $results[] = ['file' => $name, 'success' => false, 'message' => 'File size exceeds 10MB limit'];
                    continue;
                }

                $file_name = basename($name);
                $extension = RepositoryFile::getFileExtension($file_name);
                $content = '';

                if (in_array(strtolower($extension), $text_extensions)) {
                    $content = @file_get_contents($tmp);
                } else {
                    // binary file - save to storage on disk under storage/repositories/{user_id}/{repo_name}/{file_path}
                    $repoDirSafe = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'] . '/';
                    // sanitize file_path to prevent directory traversal
                    $userProvidedPath = $file_path ?: $file_name;
                    $userProvidedPath = str_replace('\\', '/', $userProvidedPath);
                    $userProvidedPath = ltrim($userProvidedPath, '/');
                    $userProvidedPath = preg_replace('#\.{2,}#', '', $userProvidedPath);
                    $destPath = $repoDirSafe . $userProvidedPath;
                    $destDir = dirname($destPath);
                    if (!is_dir($destDir)) {
                        @mkdir($destDir, 0777, true);
                    }
                    // move uploaded binary file to storage
                    if (@move_uploaded_file($tmp, $destPath)) {
                        // leave content empty in DB for binary files; file_path stores logical path
                        $content = null;
                    } else {
                        $results[] = ['file' => $file_name, 'success' => false, 'message' => 'Failed to move uploaded file to storage'];
                        continue;
                    }
                }

                $this->file->repository_id = $repo_id;
                $this->file->file_name = $file_name;
                $this->file->file_path = $file_path ?: $file_name;
                $this->file->file_size = $size;
                $this->file->file_type = $extension;
                $this->file->content = $content;

                if ($this->file->create()) {
                    $results[] = ['file' => $file_name, 'success' => true];
                } else {
                    $results[] = ['file' => $file_name, 'success' => false, 'message' => 'Failed to save file'];
                }
            }
        } else {
            // single file
            $error = $uploaded['error'];
            $size = $uploaded['size'];
            $tmp = $uploaded['tmp_name'];
            $name = $uploaded['name'];

            if ($error !== UPLOAD_ERR_OK) {
                Response::error('File upload failed: ' . $error, null, 400);
                return;
            }

            if ($size > 10 * 1024 * 1024) {
                Response::error('File size exceeds 10MB limit', null, 413);
                return;
            }

            $file_name = basename($name);
            $extension = RepositoryFile::getFileExtension($file_name);
            $content = '';

                if (in_array(strtolower($extension), $text_extensions)) {
                    $content = @file_get_contents($tmp);
                } else {
                    $repoDirSafe = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'] . '/';
                    $userProvidedPath = $file_path ?: $file_name;
                    $userProvidedPath = str_replace('\\', '/', $userProvidedPath);
                    $userProvidedPath = ltrim($userProvidedPath, '/');
                    $userProvidedPath = preg_replace('#\.{2,}#', '', $userProvidedPath);
                    $destPath = $repoDirSafe . $userProvidedPath;
                    $destDir = dirname($destPath);
                    if (!is_dir($destDir)) {
                        @mkdir($destDir, 0777, true);
                    }
                    if (@move_uploaded_file($tmp, $destPath)) {
                        $content = null;
                    } else {
                        Response::error('Failed to move uploaded file to storage', null, 500);
                        return;
                    }
                }

            $this->file->repository_id = $repo_id;
            $this->file->file_name = $file_name;
            $this->file->file_path = $file_path ?: $file_name;
            $this->file->file_size = $size;
            $this->file->file_type = $extension;
            $this->file->content = $content;

            if ($this->file->create()) {
                $results[] = ['file' => $file_name, 'success' => true];
            } else {
                $results[] = ['file' => $file_name, 'success' => false, 'message' => 'Failed to save file'];
            }
        }

        $anySuccess = count(array_filter($results, function($r){ return isset($r['success']) && $r['success']; })) > 0;

        if ($anySuccess) {
            Response::success('Files processed', $results, 201);
        } else {
            Response::error('All uploads failed', $results, 400);
        }
    }

    public function getList() {
        $repo_id = $_GET['repository_id'] ?? null;

        if (!$repo_id) {
            Response::error('Repository ID is required', null, 422);
            return;
        }

        $repo = $this->repository->getById($repo_id);

        if (!$repo) {
            Response::error('Repository not found', null, 404);
            return;
        }

        if (!$repo['is_public'] && (!Session::isAuthenticated() || $repo['user_id'] != Session::getUserId())) {
            Response::error('Access denied', null, 403);
            return;
        }

        $files = $this->file->getByRepository($repo_id);

        // annotate files with whether a disk copy exists (for binary files saved to storage)
        foreach ($files as &$f) {
            $f['has_disk'] = false;
            if (empty($f['content'])) {
                $disk = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'] . '/' . ltrim(str_replace('\\', '/', $f['file_path']), '/');
                if (file_exists($disk)) {
                    $f['has_disk'] = true;
                }
            } else {
                $f['has_disk'] = true;
            }
        }

        Response::success('Files retrieved', $files);
    }

    public function getContent() {
        $file_id = $_GET['id'] ?? null;

        if (!$file_id) {
            Response::error('File ID is required', null, 422);
            return;
        }

        $file = $this->file->getById($file_id);

        if (!$file) {
            Response::error('File not found', null, 404);
            return;
        }

        $repo = $this->repository->getById($file['repository_id']);

        if (!$repo['is_public'] && (!Session::isAuthenticated() || $repo['user_id'] != Session::getUserId())) {
            Response::error('Access denied', null, 403);
            return;
        }

        Response::success('File content retrieved', $file);
    }

    public function download() {
        $file_id = $_GET['id'] ?? null;

        if (!$file_id) {
            Response::error('File ID is required', null, 422);
            return;
        }

        $file = $this->file->getById($file_id);

        if (!$file) {
            Response::error('File not found', null, 404);
            return;
        }

        $repo = $this->repository->getById($file['repository_id']);

        if (!$repo['is_public'] && (!Session::isAuthenticated() || $repo['user_id'] != Session::getUserId())) {
            Response::error('Access denied', null, 403);
            return;
        }

        if (empty($file['content'])) {
            // try to find file on disk under storage/repositories/{user_id}/{repo_name}/{file_path}
            $storagePath = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'] . '/' . ltrim(str_replace('\\', '/', $file['file_path']), '/');
            if (file_exists($storagePath)) {
                $mime = RepositoryFile::getMimeType($file['file_type'] ?? pathinfo($storagePath, PATHINFO_EXTENSION));
                header('Content-Type: ' . $mime);
                header('Content-Length: ' . filesize($storagePath));
                header('Content-Disposition: attachment; filename="' . basename($file['file_name']) . '"');
                readfile($storagePath);
                exit;
            }

            Response::error('No downloadable content for this file', null, 404);
            return;
        }

        $mime = RepositoryFile::getMimeType($file['file_type'] ?? 'txt');
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . strlen($file['content']));
        header('Content-Disposition: attachment; filename="' . basename($file['file_name']) . '"');
        echo $file['content'];
        exit;
    }

    public function downloadAll() {
        $repo_id = $_GET['repository_id'] ?? null;

        if (!$repo_id) {
            Response::error('Repository ID is required', null, 422);
            return;
        }

        $repo = $this->repository->getById($repo_id);

        if (!$repo) {
            Response::error('Repository not found', null, 404);
            return;
        }

        if (!$repo['is_public'] && (!Session::isAuthenticated() || $repo['user_id'] != Session::getUserId())) {
            Response::error('Access denied', null, 403);
            return;
        }

        $files = $this->file->getByRepository($repo_id);

        // Determine which files are actually downloadable: either have DB content or exist on disk
        $downloadable = [];
        foreach ($files as $f) {
            if (!empty($f['content'])) {
                $downloadable[] = $f;
                continue;
            }

            $disk = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'] . '/' . ltrim(str_replace('\\', '/', $f['file_path']), '/');
            if (file_exists($disk)) {
                $downloadable[] = $f;
            }
        }

        if (empty($downloadable)) {
            Response::error('No downloadable files in this repository', null, 404);
            return;
        }

        $zipPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'repo_' . $repo_id . '_' . time() . '.zip';

        // Ensure ZipArchive is available
        if (!class_exists('ZipArchive')) {
            Response::error('Zip extension is not available on the server. Please enable the PHP zip extension (php_zip / ZipArchive) in your php.ini and restart the web server.', null, 500);
            return;
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
            Response::error('Failed to create zip archive', null, 500);
            return;
        }

        foreach ($downloadable as $f) {
            $localName = $f['file_path'] ?: $f['file_name'];
            if (!empty($f['content'])) {
                $zip->addFromString($localName, $f['content']);
                continue;
            }

            // disk path (we already checked existence above, but re-resolve for safety)
            $disk = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'] . '/' . ltrim(str_replace('\\', '/', $f['file_path']), '/');
            if (file_exists($disk)) {
                $zip->addFile($disk, $localName);
            }
        }

        $zip->close();

        if (!file_exists($zipPath)) {
            Response::error('Failed to create archive', null, 500);
            return;
        }

        header('Content-Type: application/zip');
        header('Content-Length: ' . filesize($zipPath));
        header('Content-Disposition: attachment; filename="repository_' . $repo_id . '.zip"');
        readfile($zipPath);
        @unlink($zipPath);
        exit;
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
            return;
        }

        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $file_id = $input['id'] ?? null;

        if (!$file_id) {
            Response::error('File ID is required', null, 422);
            return;
        }

        $file = $this->file->getById($file_id);
        $repo = $this->repository->getById($file['repository_id']);

        if (!$repo || $repo['user_id'] != Session::getUserId()) {
            Response::error('Access denied', null, 403);
            return;
        }

        if ($this->file->delete($file_id)) {
            Response::success('File deleted successfully');
        } else {
            Response::error('Failed to delete file', null, 500);
        }
    }
}

if ($_GET['action'] ?? null) {
    $controller = new FileController();
    $action = $_GET['action'];

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        Response::error('Action not found', null, 404);
    }
} else {
    Response::error('Action parameter is required', null, 400);
}
