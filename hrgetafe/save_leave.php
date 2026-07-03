<?php
require_once 'helpers.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: leave_apply.php'); exit; }
if (!validate_csrf($_POST['csrf'] ?? '')) { echo "CSRF fail"; exit; }

$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';
$leave_type = intval($_POST['leave_type'] ?? 0);
$reason = trim($_POST['reason'] ?? '');

if (!$start || !$end || !$leave_type) { flash_set('msg','Missing fields'); header('Location: leave_apply.php'); exit; }
$days = (strtotime($end) - strtotime($start))/86400 + 1;
if ($days <= 0) { flash_set('msg','Invalid dates'); header('Location: leave_apply.php'); exit; }

$pdo = db();
$stmt = $pdo->prepare("INSERT INTO leave_requests (employee_id, leave_type, start_date, end_date, days, reason, status, requested_at) VALUES (:e,:lt,:s,:en,:days,:reason,'Pending',NOW())");
$stmt->execute([
    'e'=> $_SESSION['employee_id'] ?? null,
    'lt'=> $leave_type,
    's'=> $start,
    'en'=> $end,
    'days'=> $days,
    'reason'=> $reason
]);
flash_set('msg','Leave request submitted');
header('Location: index.php');
exit;
?>