<?php
// /includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function check_rate_limit($pdo, $ip, $action, $max_attempts = 5, $minutes = 15) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM rate_limits WHERE ip = ? AND action = ? AND created_at > (NOW() - INTERVAL ? MINUTE)");
    $stmt->execute([$ip, $action, $minutes]);
    $count = $stmt->fetchColumn();
    return $count < $max_attempts;
}

function add_rate_limit($pdo, $ip, $action) {
    $stmt = $pdo->prepare("INSERT INTO rate_limits (ip, action) VALUES (?, ?)");
    $stmt->execute([$ip, $action]);
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

