<?php
require_once __DIR__ . '/../src/utils/Session.php';

Session::start();

if (!Session::isAuthenticated()) {
    header('Location: /public/login.php');
    exit;
}

include __DIR__ . '/../src/views/repository.php';
