<?php
/**
 * GradeCTF - Authentication Functions
 */

require_once __DIR__ . '/../config/app.php';

function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'domain'   => '',
            'secure'   => false,
            'httponly'  => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function is_authenticated(): bool {
    return isset($_SESSION['user_id']);
}

function has_team(): bool {
    return isset($_SESSION['team_id']);
}

function require_login() {
    if (!is_authenticated()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function require_team() {
    if (!has_team()) {
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}

function get_logged_in_user(): ?array {
    if (!is_authenticated()) return null;
    $db = Database::getInstance();
    return $db->fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
}

function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function get_user_by_id(int $id): ?array {
    $db = Database::getInstance();
    return $db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
}

function get_user_by_username(string $username): ?array {
    $db = Database::getInstance();
    return $db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
}
