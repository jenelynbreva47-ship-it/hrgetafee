<?php
require_once 'auth.php';
require_login();
$pdo = db();

$stmt = $pdo->query("SELECT id, employee_number, first_name, last_name, position, department, status FROM employees ORDER BY last_name, first_name");
$emps = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Employees - HRGetafe</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Employees</h1>
    <p><a href="employee_form.php">+ Add employee</a> | <a href="index.php">Back</a></p>
    <table class="grid">
      <thead><tr><th>#</th><th>Employee No</th><th>Name</th><th>Position</th><th>Dept</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($emps as $e): ?>
        <tr>
          <td><?=htmlspecialchars($e['id'])?></td>
          <td><?=htmlspecialchars($e['employee_number'])?></td>
          <td><?=htmlspecialchars($e['last_name'].', '.$e['first_name'])?></td>
          <td><?=htmlspecialchars($e['position'])?></td>
          <td><?=htmlspecialchars($e['department'])?></td>
          <td><?=htmlspecialchars($e['status'])?></td>
          <td><a href="employee_form.php?id=<?=urlencode($e['id'])?>">Edit</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>