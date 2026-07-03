<?php
require_once 'helpers.php';
require_login();
$token = csrf_token();
$flash = flash_get('msg');
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Change password - HRGetafe</title>
<link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h1>Change password</h1>
    <?php if ($flash): ?><div class="ok"><?=e($flash)?></div><?php endif; ?>
    <form method="post" action="save_password.php">
      <input type="hidden" name="csrf" value="<?=e($token)?>">
      <label>Current password
        <input type="password" name="current_password" required>
      </label>
      <label>New password
        <input type="password" name="new_password" required>
      </label>
      <label>Confirm new password
        <input type="password" name="confirm_password" required>
      </label>
      <div><button type="submit">Change password</button> <a href="index.php">Cancel</a></div>
    </form>
  </div>
</body>
</html>