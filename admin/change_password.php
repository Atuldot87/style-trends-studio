<?php
$pageTitle = 'Change Password';
require_once '_header.php';

$msg = ''; $msgType = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $cnf = $_POST['confirm_password'] ?? '';
    $uid = $_SESSION['admin_id'];
    $user = $db->query("SELECT password_hash FROM admin_users WHERE id=$uid")->fetch_assoc();
    if (!password_verify($old, $user['password_hash'])) {
        $msg = 'Current password is incorrect.'; $msgType = 'error';
    } elseif (strlen($new) < 8) {
        $msg = 'New password must be at least 8 characters.'; $msgType = 'error';
    } elseif ($new !== $cnf) {
        $msg = 'New passwords do not match.'; $msgType = 'error';
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT, ['cost'=>12]);
        $db->query("UPDATE admin_users SET password_hash='$hash' WHERE id=$uid");
        $msg = 'Password updated successfully!';
    }
}
?>
<div style="max-width:480px;">
  <?php if ($msg): ?>
  <div style="background:<?= $msgType==='success'?'rgba(39,174,96,.15)':'rgba(192,57,43,.15)' ?>;border:1px solid <?= $msgType==='success'?'#27ae60':'#c0392b' ?>;padding:12px 20px;border-radius:4px;margin-bottom:20px;color:<?= $msgType==='success'?'#2ecc71':'#e74c3c' ?>;">
    <i class="fas fa-<?= $msgType==='success'?'check-circle':'exclamation-circle' ?>"></i> <?= $msg ?>
  </div>
  <?php endif; ?>
  <div class="form-section">
    <h3><i class="fas fa-key"></i> Change Password</h3>
    <form method="POST">
      <div class="form-group">
        <label>Current Password *</label>
        <input type="password" name="old_password" required placeholder="Enter current password">
      </div>
      <div class="form-group">
        <label>New Password *</label>
        <input type="password" name="new_password" required placeholder="Min 8 characters">
      </div>
      <div class="form-group">
        <label>Confirm New Password *</label>
        <input type="password" name="confirm_password" required placeholder="Repeat new password">
      </div>
      <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">
        <i class="fas fa-save"></i> Update Password
      </button>
    </form>
  </div>
</div>
<?php require_once '_footer.php'; ?>
