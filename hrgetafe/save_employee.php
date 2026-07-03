<?php
require_once 'config.php';
require_once 'auth.php';
require_login();
$pdo = db();

$data = [
  'first_name'=>$_POST['first_name'] ?? null,
  'last_name'=>$_POST['last_name'] ?? null,
  'employee_number'=>$_POST['employee_number'] ?? null,
  'position'=>$_POST['position'] ?? null,
  'department'=>$_POST['department'] ?? null
];

if(!empty($_POST['id'])) {
    $stmt = $pdo->prepare("UPDATE employees SET first_name=:first_name, last_name=:last_name, position=:position, department=:department, employee_number=:employee_number WHERE id = :id");
    $data['id'] = $_POST['id'];
    $stmt->execute($data);
    // log
} else {
    $stmt = $pdo->prepare("INSERT INTO employees (first_name,last_name,employee_number,position,department) VALUES (:first_name,:last_name,:employee_number,:position,:department)");
    $stmt->execute($data);
    // log
}
header('Location: employees.php?success=1');
exit;
?>