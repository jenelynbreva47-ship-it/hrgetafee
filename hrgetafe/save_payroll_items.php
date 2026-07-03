<?php
require_once 'helpers.php';
require_login();
if (!is_hr_or_payroll()) { http_response_code(403); echo "Forbidden"; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!validate_csrf($_POST['csrf'] ?? '')) { echo "CSRF fail"; exit; }
$run_id = intval($_POST['run_id'] ?? 0);
$basic = $_POST['basic'] ?? [];
$allow = $_POST['allow'] ?? [];
$ded = $_POST['ded'] ?? [];

$pdo = db();
$pdo->beginTransaction();
try {
    // delete existing items for run (safe)
    $stmt = $pdo->prepare("DELETE FROM payroll_items WHERE payroll_run_id = :rid");
    $stmt->execute(['rid'=>$run_id]);
    $ins = $pdo->prepare("INSERT INTO payroll_items (payroll_run_id, employee_id, basic_pay, allowances, deductions) VALUES (:rid,:eid,:basic,:allow,:ded)");
    foreach ($basic as $eid => $b) {
        $a = floatval($allow[$eid] ?? 0);
        $d = floatval($ded[$eid] ?? 0);
        $ins->execute(['rid'=>$run_id,'eid'=>$eid,'basic'=>floatval($b),'allow'=>$a,'ded'=>$d]);
    }
    $pdo->commit();
    flash_set('msg','Payroll items saved');
    header('Location: payroll_items.php?run_id='.$run_id);
    exit;
} catch (Exception $ex) {
    $pdo->rollBack();
    echo "Error: ".$ex->getMessage();
}
?>