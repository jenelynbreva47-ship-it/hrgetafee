<?php
require_once 'helpers.php';
require_login();
if (!is_hr_or_payroll()) { http_response_code(403); echo "Forbidden"; exit; }
$run_id = intval($_GET['run_id'] ?? 0);
if (!$run_id) { header('Location: index.php'); exit; }
$pdo = db();
$stmt = $pdo->prepare("SELECT pi.*, e.first_name, e.last_name, e.employee_number FROM payroll_items pi JOIN employees e ON e.id = pi.employee_id WHERE pi.payroll_run_id = :rid");
$stmt->execute(['rid'=>$run_id]);
$rows = $stmt->fetchAll();

$filename = "payroll_run_{$run_id}.csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="'.$filename.'"');
$out = fopen('php://output','w');
fputcsv($out, ['Employee No','First Name','Last Name','Basic Pay','Allowances','Deductions','Net Pay']);
foreach ($rows as $r) {
    $net = $r['basic_pay'] + $r['allowances'] - $r['deductions'];
    fputcsv($out, [$r['employee_number'],$r['first_name'],$r['last_name'],$r['basic_pay'],$r['allowances'],$r['deductions'],$net]);
}
fclose($out);
exit;
?>