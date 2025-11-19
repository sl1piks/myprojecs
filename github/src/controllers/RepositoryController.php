<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Repository.php';
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../utils/Response.php';

class RepositoryController {
    private $repository;
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->repository = new Repository($this->db);
        Session::start();
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
        }

        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (empty($input['name']) || strlen($input['name']) < 1) {
            Response::error('Repository name is required', null, 422);
        }

        $this->repository->user_id = Session::getUserId();
        $this->repository->name = $input['name'];
        $this->repository->description = $input['description'] ?? '';
        $this->repository->is_public = $input['is_public'] ? 1 : 0;

        if ($this->repository->create()) {
            Response::success('Repository created successfully', null, 201);
        } else {
            Response::error('Failed to create repository', null, 500);
        }
    }

    public function getList() {
        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
        }

        $repos = $this->repository->getByUserId(Session::getUserId());
        Response::success('Repositories retrieved', $repos);
    }

    public function getDetail() {
        $repo_id = $_GET['id'] ?? null;

        if (!$repo_id) {
            Response::error('Repository ID is required', null, 422);
        }

        $repo = $this->repository->getById($repo_id);

        if (!$repo) {
            Response::error('Repository not found', null, 404);
        }

        if (!$repo['is_public'] && (!Session::isAuthenticated() || $repo['user_id'] != Session::getUserId())) {
            Response::error('Access denied', null, 403);
        }

        Response::success('Repository retrieved', $repo);
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
        }

        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $repo_id = $input['id'] ?? null;

        if (!$repo_id) {
            Response::error('Repository ID is required', null, 422);
        }

        $repo = $this->repository->getById($repo_id);

        if (!$repo || $repo['user_id'] != Session::getUserId()) {
            Response::error('Access denied', null, 403);
        }

        if ($this->repository->delete($repo_id)) {
            Response::success('Repository deleted successfully');
        } else {
            Response::error('Failed to delete repository', null, 500);
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
        }

        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $this->repository->id = $input['id'] ?? null;
        $repo = $this->repository->getById($this->repository->id);

        if (!$repo || $repo['user_id'] != Session::getUserId()) {
            Response::error('Access denied', null, 403);
        }

        $this->repository->name = $input['name'] ?? $repo['name'];
        $this->repository->description = $input['description'] ?? $repo['description'];
        $this->repository->is_public = isset($input['is_public']) ? ($input['is_public'] ? 1 : 0) : $repo['is_public'];

        if ($this->repository->update()) {
            Response::success('Repository updated successfully');
        } else {
            Response::error('Failed to update repository', null, 500);
        }
    }
}

if ($_GET['action'] ?? null) {
    $controller = new RepositoryController();
    $action = $_GET['action'];

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        Response::error('Action not found', null, 404);
    }
}
