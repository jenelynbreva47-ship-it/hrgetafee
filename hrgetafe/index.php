<?php
require_once 'auth.php';
require_login();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>HRGetafe - Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>HRGetafe</h1>
    <p>Welcome to the HR management system.</p>
    <ul class="menu">
      <li><a href="employees.php">Employees</a></li>
      <li><a href="attendance_kiosk.php" target="_blank">Attendance Kiosk</a></li>
      <li><a href="hrgetafe_schema.sql" download>Database schema (SQL)</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>
</body>
</html>