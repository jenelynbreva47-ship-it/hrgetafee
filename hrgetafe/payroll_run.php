<?php
require_once 'helpers.php';
require_login();
if (!is_hr_or_payroll()) { http_response_code(403); echo "Forbidden"; exit; }
$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Create payroll run - HRGetafe</title>
<link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h1>Create payroll run</h1>
    <form method="post" action="save_payroll_run.php">
      <input type="hidden" name="csrf" value="<?=e($token)?>">
      <label>Run name
        <input name="run_name" required>
      </label>
      <label>Period start
        <input type="date" name="period_start" required>
      </label>
      <label>Period end
        <input type="date" name="period_end" required>
      </label>
      <div><button type="submit">Create run</button> <a href="index.php">Cancel</a></div>
    </form>
  </div>
</body></html>