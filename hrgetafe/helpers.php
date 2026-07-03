<?php
// helpers.php - CSRF, flashes, role checks, current user helper
require_once 'config.php';
require_once 'auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function csrf_token() {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['_csrf'];
}
function validate_csrf($token) {
    return isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], (string)$token);
}

function flash_set($key, $msg) {
    if (!isset($_SESSION['_flash'])) $_SESSION['_flash'] = [];
    $_SESSION['_flash'][$key] = $msg;
}
function flash_get($key) {
    if (!isset($_SESSION['_flash'][$key])) return null;
    $v = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $v;
}

function current_user() {
    $uid = $_SESSION['user_id'] ?? null;
    if (!$uid) return null;
    $pdo = db();
    $stmt = $pdo->prepare("SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.id = :id LIMIT 1");
    $stmt->execute(['id'=>$uid]);
    return $stmt->fetch();
}

function require_role($roleName) {
    $user = current_user();
    if (!$user) {
        header('Location: login.php'); exit;
    }
    if ($user['role_name'] !== $roleName) {
        http_response_code(403);
        echo "Forbidden: requires role {$roleName}";
        exit;
    }
}
function has_role($roleName) {
    $user = current_user();
    return $user && $user['role_name'] === $roleName;
}
function is_hr_or_payroll() {
    $user = current_user();
    if (!$user) return false;
    return in_array($user['role_name'], ['hr_admin','payroll']);
}
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>