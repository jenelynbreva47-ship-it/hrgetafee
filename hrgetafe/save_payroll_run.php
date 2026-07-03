<?php
require_once 'helpers.php';
require_login();
if (!is_hr_or_payroll()) { http_response_code(403); echo "Forbidden"; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: payroll_run.php'); exit; }
if (!validate_csrf($_POST['csrf'] ?? '')) { echo "CSRF fail"; exit; }

$name = trim($_POST['run_name'] ?? '');
$start = $_POST['period_start'] ?? '';
$end = $_POST['period_end'] ?? '';
if (!$name || !$start || !$end) { flash_set('msg','Missing fields'); header('Location: payroll_run.php'); exit; }

$pdo = db();
$stmt = $pdo->prepare("INSERT INTO payroll_runs (run_name, period_start, period_end, created_by, created_at) VALUES (:n,:s,:e,:b,NOW())");
$stmt->execute(['n'=>$name,'s'=>$start,'e'=>$end,'b'=>$_SESSION['user_id']]);
$run_id = $pdo->lastInsertId();
header("Location: payroll_items.php?run_id=".$run_id);
exit;
?>