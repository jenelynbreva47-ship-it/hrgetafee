<?php
// attendance kiosk doesn't require login if you want, but we require login here to record who processed.
// If you want kiosk open to everyone, remove require_login() and current_user_id usage in attendance_action.php.
require_once 'auth.php';
require_login();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Attendance Kiosk - HRGetafe</title>
  <link rel="stylesheet" href="style.css">
  <script src="attendance.js"></script>
</head>
<body>
  <div class="card">
    <h2>Attendance Kiosk</h2>
    <form id="kioskForm" onsubmit="return false;">
      <label>Employee number
        <input id="employee_number" name="employee_number" required>
      </label>
      <div class="buttons">
        <button onclick="doAttendance('timein')">Time In</button>
        <button onclick="doAttendance('timeout')">Time Out</button>
      </div>
      <div id="result" style="margin-top:12px"></div>
    </form>
    <p><a href="index.php">Back</a></p>
  </div>

  <script>
  function setResult(t, cls) {
    const el = document.getElementById('result');
    el.innerText = t;
    el.className = cls || '';
  }
  async function doAttendance(action) {
    const num = document.getElementById('employee_number').value.trim();
    if (!num) { setResult('Enter employee number','error'); return; }
    try {
      const form = new URLSearchParams();
      form.append('employee_number', num);
      form.append('action', action);
      const resp = await fetch('attendance_action.php', { method:'POST', body: form });
      const data = await resp.json();
      if (data.status === 'ok') {
        setResult(`${action} recorded at ${data.time}`, 'ok');
        document.getElementById('employee_number').value = '';
      } else {
        setResult(data.message || 'Error', 'error');
      }
    } catch (err) {
      setResult('Network error','error');
    }
  }
  </script>
</body>
</html>