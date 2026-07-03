<?php
require_once 'config.php';
session_start();

function login($username, $password) {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT id, password_hash, role_id FROM users WHERE username = :u");
    $stmt->execute(['u'=>$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        return true;
    }
    return false;
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}
?>