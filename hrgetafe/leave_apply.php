<?php
require_once 'helpers.php';
require_login();
$pdo = db();
$stmt = $pdo->query("SELECT id,name FROM leave_types ORDER BY name");
$types = $stmt->fetchAll();
$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Apply Leave - HRGetafe</title>
<link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h1>Apply for leave</h1>
    <form method="post" action="save_leave.php">
      <input type="hidden" name="csrf" value="<?=e($token)?>">
      <label>Leave type
        <select name="leave_type" required>
          <?php foreach($types as $t): ?>
            <option value="<?=e($t['id'])?>"><?=e($t['name'])?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Start date
        <input type="date" name="start_date" required>
      </label>
      <label>End date
        <input type="date" name="end_date" required>
      </label>
      <label>Reason
        <textarea name="reason" rows="3"></textarea>
      </label>
      <div><button type="submit">Submit request</button> <a href="index.php">Cancel</a></div>
    </form>
  </div>
</body></html>