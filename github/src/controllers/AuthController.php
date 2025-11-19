<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../utils/Response.php';

class AuthController {
    private $user;
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
        $this->user = new User($this->db->conn ?? null);
        Session::start();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $rules = [
            'email' => ['required' => true, 'email' => true],
            'username' => ['required' => true, 'username' => true],
            'password' => ['required' => true, 'password' => true],
            'password_confirm' => ['required' => true]
        ];

        if (!Validator::validate($input, $rules)) {
            Response::error('Validation failed', Validator::getErrors(), 422);
        }

        if ($input['password'] !== $input['password_confirm']) {
            Response::error('Passwords do not match', null, 422);
        }

        if ($this->user->findByEmail($input['email'])) {
            Response::error('Email already registered', null, 409);
        }

        if ($this->user->findByUsername($input['username'])) {
            Response::error('Username already taken', null, 409);
        }

        $this->user->username = $input['username'];
        $this->user->email = $input['email'];
        $this->user->password = $input['password'];
        $this->user->avatar_url = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($input['username']);

        if ($this->user->create()) {
            Response::success('Registration successful', null, 201);
        } else {
            Response::error('Registration failed', null, 500);
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Invalid request method', null, 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $rules = [
            'email' => ['required' => true, 'email' => true],
            'password' => ['required' => true]
        ];

        if (!Validator::validate($input, $rules)) {
            Response::error('Validation failed', Validator::getErrors(), 422);
        }

        $user = $this->user->findByEmail($input['email']);

        if (!$user || !$this->user->verifyPassword($input['password'], $user['password'])) {
            Response::error('Invalid credentials', null, 401);
        }

        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);
        Session::set('email', $user['email']);
        Session::set('avatar_url', $user['avatar_url']);

        Response::success('Login successful', [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email']
        ]);
    }

    public function logout() {
        Session::destroy();
        Response::success('Logout successful');
    }

    public function getProfile() {
        if (!Session::isAuthenticated()) {
            Response::error('Unauthorized', null, 401);
        }

        $user = $this->user->findById(Session::getUserId());

        if (!$user) {
            Response::error('User not found', null, 404);
        }

        unset($user['password']);
        Response::success('Profile retrieved', $user);
    }
}

if ($_GET['action'] ?? null) {
    $controller = new AuthController();
    $action = $_GET['action'];

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        Response::error('Action not found', null, 404);
    }
}
