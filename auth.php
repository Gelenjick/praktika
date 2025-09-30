<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__.'/db.php';

function current_user() {
    if (!empty($_SESSION['user_id'])) {
        $stmt = db()->prepare('SELECT id, name, email, is_admin FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function is_admin() {
    $u = current_user();
    return $u && (int)$u['is_admin'] === 1;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: '.url('enter.php'));
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Доступ запрещён</p>';
        exit;
    }
}

function url($path) {
    $base = rtrim(constant('BASE_URL'), '/');
    return $base . '/' . ltrim($path, '/');
}
