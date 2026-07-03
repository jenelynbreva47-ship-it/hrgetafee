<?php
require_once 'helpers.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: change_password.php'); exit;
}
if (!validate_csrf($_POST['csrf'] ?? '')) {
    echo "CSRF validation failed"; exit;
}
$uid = $_SESSION['user_id'];
$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
if ($new !== $confirm) { flash_set('msg','New passwords do not match'); header('Location: change_password.php'); exit; }

$pdo = db();
$stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = :id");
$stmt->execute(['id'=>$uid]);
$row = $stmt->fetch();
if (!$row || !password_verify($current, $row['password_hash'])) {
    flash_set('msg','Current password incorrect');
    header('Location: change_password.php'); exit;
}
$hash = password_hash($new, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash = :p WHERE id = :id");
$stmt->execute(['p'=>$hash,'id'=>$uid]);
flash_set('msg','Password changed');
header('Location: change_password.php'); exit;
?>