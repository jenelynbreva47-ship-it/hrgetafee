// simple helper (the kiosk page has its own script; keep this for reuse)
async function attendanceAction(employeeIdOrNumber, action) {
  const form = new URLSearchParams();
  if (Number.isInteger(employeeIdOrNumber)) form.append('employee_id', employeeIdOrNumber);
  else form.append('employee_number', employeeIdOrNumber);
  form.append('action', action);
  const resp = await fetch('attendance_action.php', { method:'POST', body: form });
  return await resp.json();
}