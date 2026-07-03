<?php
require_once 'auth.php';
require_login();
$pdo = db();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$employee = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = :id");
    $stmt->execute(['id'=>$id]);
    $employee = $stmt->fetch();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $id ? 'Edit' : 'Add' ?> Employee - HRGetafe</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1><?= $id ? 'Edit' : 'Add' ?> Employee</h1>
    <form method="post" action="save_employee.php">
      <input type="hidden" name="id" value="<?=htmlspecialchars($employee['id'] ?? '')?>">
      <label>Employee number
        <input name="employee_number" value="<?=htmlspecialchars($employee['employee_number'] ?? '')?>" required>
      </label>
      <label>First name
        <input name="first_name" value="<?=htmlspecialchars($employee['first_name'] ?? '')?>" required>
      </label>
      <label>Last name
        <input name="last_name" value="<?=htmlspecialchars($employee['last_name'] ?? '')?>" required>
      </label>
      <label>Position
        <input name="position" value="<?=htmlspecialchars($employee['position'] ?? '')?>">
      </label>
      <label>Department
        <input name="department" value="<?=htmlspecialchars($employee['department'] ?? '')?>">
      </label>
      <label>Status
        <select name="status">
          <?php $s = $employee['status'] ?? 'Active'; ?>
          <option <?= $s==='Active'?'selected':'' ?>>Active</option>
          <option <?= $s==='Inactive'?'selected':'' ?>>Inactive</option>
          <option <?= $s==='On Leave'?'selected':'' ?>>On Leave</option>
        </select>
      </label>
      <div><button type="submit">Save</button> <a href="employees.php">Cancel</a></div>
    </form>
  </div>
</body>
</html>