<?php
require_once 'helpers.php';
require_login();
if (!has_role('hr_admin')) { http_response_code(403); echo "Forbidden"; exit; }
$pdo = db();
$stmt = $pdo->query("SELECT lr.*, e.first_name, e.last_name, lt.name as leave_name FROM leave_requests lr LEFT JOIN employees e ON e.id = lr.employee_id LEFT JOIN leave_types lt ON lt.id = lr.leave_type ORDER BY lr.requested_at DESC");
$rows = $stmt->fetchAll();
$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Leave requests - HRGetafe</title>
<link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h1>Leave requests</h1>
    <table class="grid"><thead><tr><th>#</th><th>Employee</th><th>Type</th><th>Period</th><th>Days</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=e($r['id'])?></td>
        <td><?=e($r['last_name'].', '.$r['first_name'])?></td>
        <td><?=e($r['leave_name'])?></td>
        <td><?=e($r['start_date']).' → '.e($r['end_date'])?></td>
        <td><?=e($r['days'])?></td>
        <td><?=e($r['reason'])?></td>
        <td><?=e($r['status'])?></td>
        <td>
          <?php if ($r['status'] === 'Pending'): ?>
            <form method="post" action="leave_action.php" style="display:inline">
              <input type="hidden" name="csrf" value="<?=e($token)?>">
              <input type="hidden" name="id" value="<?=e($r['id'])?>">
              <input type="hidden" name="action" value="approve">
              <button type="submit">Approve</button>
            </form>
            <form method="post" action="leave_action.php" style="display:inline;margin-left:6px">
              <input type="hidden" name="csrf" value="<?=e($token)?>">
              <input type="hidden" name="id" value="<?=e($r['id'])?>">
              <input type="hidden" name="action" value="deny">
              <button type="submit">Deny</button>
            </form>
          <?php else: ?>
            <?=e($r['decided_by'] ?? '')?> @ <?=e($r['decided_at'] ?? '')?>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table>
    <p><a href="index.php">Back</a></p>
  </div>
</body></html>