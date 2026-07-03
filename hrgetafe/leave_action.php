<?php
require_once 'helpers.php';
require_login();
if (!has_role('hr_admin')) { http_response_code(403); echo "Forbidden"; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: leave_requests.php'); exit; }
if (!validate_csrf($_POST['csrf'] ?? '')) { echo "CSRF failed"; exit; }
$id = intval($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
if (!$id || !in_array($action, ['approve','deny'])) { header('Location: leave_requests.php'); exit; }

$status = $action === 'approve' ? 'Approved' : 'Denied';
$pdo = db();
$stmt = $pdo->prepare("UPDATE leave_requests SET status = :s, decided_by = :db, decided_at = NOW() WHERE id = :id");
$stmt->execute(['s'=>$status,'db'=>$_SESSION['user_id'],'id'=>$id]);
flash_set('msg','Leave request '.$status);
header('Location: leave_requests.php');
exit;
?>