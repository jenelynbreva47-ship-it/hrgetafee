<?php
require_once 'helpers.php';
require_login();
if (!is_hr_or_payroll()) { http_response_code(403); echo "Forbidden"; exit; }
$run_id = intval($_GET['run_id'] ?? 0);
if (!$run_id) { header('Location: payroll_run.php'); exit; }
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM payroll_runs WHERE id = :id LIMIT 1"); $stmt->execute(['id'=>$run_id]); $run = $stmt->fetch();
$emps = $pdo->query("SELECT id, employee_number, first_name, last_name FROM employees ORDER BY last_name")->fetchAll();
$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Payroll items - HRGetafe</title>
<link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h1>Payroll items for: <?=e($run['run_name'])?></h1>
    <form method="post" action="save_payroll_items.php">
      <input type="hidden" name="csrf" value="<?=e($token)?>">
      <input type="hidden" name="run_id" value="<?=e($run_id)?>">
      <table class="grid"><thead><tr><th>#</th><th>Employee</th><th>Basic</th><th>Allowances</th><th>Deductions</th></tr></thead><tbody>
      <?php foreach($emps as $i=>$emp): $idx = $i+1; ?>
        <tr>
          <td><?=e($idx)?></td>
          <td><?=e($emp['last_name'].', '.$emp['first_name']).' ('.e($emp['employee_number']).')'?></td>
          <td><input type="number" step="0.01" name="basic[<?=e($emp['id'])?>]" value="0"></td>
          <td><input type="number" step="0.01" name="allow[<?=e($emp['id'])?>]" value="0"></td>
          <td><input type="number" step="0.01" name="ded[<?=e($emp['id'])?>]" value="0"></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table>
      <div><button type="submit">Save payroll items</button> <a href="index.php">Cancel</a></div>
    </form>
    <p><a href="export_payroll.php?run_id=<?=e($run_id)?>">Export CSV</a></p>
  </div>
</body></html>