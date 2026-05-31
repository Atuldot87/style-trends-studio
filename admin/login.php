<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (isAdminLoggedIn()) {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT id,username,password_hash,full_name,role FROM admin_users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_user'] = $user['username'];
            $db->query("UPDATE admin_users SET last_login=NOW() WHERE id={$user['id']}");
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login | Style Trends Studio</title>
<link rel="icon" href="../assets/images/favicon.ico">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body{background:radial-gradient(ellipse at 30% 50%,#1a1200 0%,#0a0a0a 70%);min-height:100vh;}
.login-card{animation:fadeUp .6s ease both;}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
.login-alert{background:rgba(192,57,43,.15);border:1px solid rgba(192,57,43,.4);color:#e74c3c;padding:12px 16px;border-radius:4px;font-size:.85rem;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.input-wrap{position:relative;}
.input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gold);font-size:.9rem;}
.input-wrap input{padding-left:40px;}
.toggle-pass{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:.9rem;}
</style>
</head>
<body>
<div class="admin-login-page">
  <div class="login-card">
    <img src="../assets/images/logo-clean.png" alt="Logo" class="logo-img">
    <h2 style="color:var(--white);">Admin <span class="gold">Login</span></h2>
    <p class="sub">STYLE TRENDS STUDIO · MANAGEMENT</p>
    <?php if ($error): ?>
    <div class="login-alert"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label>Username</label>
        <div class="input-wrap">
          <i class="fas fa-user"></i>
          <input type="text" name="username" placeholder="Enter username" required autofocus value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="passInput" placeholder="Enter password" required>
          <button type="button" class="toggle-pass" onclick="togglePass()"><i class="fas fa-eye" id="eyeIcon"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:15px;margin-top:8px;">
        <i class="fas fa-sign-in-alt"></i>Login to Dashboard
      </button>
    </form>
    <p style="margin-top:20px;font-size:.75rem;color:var(--text-muted);">
      <i class="fas fa-shield-alt" style="color:var(--gold);margin-right:5px;"></i>
      Secure admin access only. Default: admin / Admin@123
    </p>
    <a href="../index.php" style="display:block;margin-top:14px;font-size:.8rem;color:var(--text-muted);text-align:center;">
      <i class="fas fa-arrow-left"></i> Back to Website
    </a>
  </div>
</div>
<script>
function togglePass(){
  const inp = document.getElementById('passInput');
  const eye = document.getElementById('eyeIcon');
  if(inp.type==='password'){inp.type='text';eye.className='fas fa-eye-slash';}
  else{inp.type='password';eye.className='fas fa-eye';}
}
</script>
</body>
</html>
