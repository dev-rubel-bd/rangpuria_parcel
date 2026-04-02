<?php
// admin/login.php
session_start();
if (isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }

require_once '../config/db.php';
require_once '../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email']);
    $password = $_POST['password'];
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM admins WHERE email = :e');
    $stmt->execute([':e' => $email]);
    $admin = $stmt->fetch();
    if ($admin && verifyPassword($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_role'] = $admin['role'];
        header('Location: index.php');
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Rangpuria Parcel</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  body { background: linear-gradient(135deg,#1A2332,#0F172A); min-height:100vh; display:flex; align-items:center; font-family:'Hind Siliguri',sans-serif; }
  .login-card { background:#fff; border-radius:16px; padding:44px; max-width:420px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,.4); }
  .brand { font-family:'Baloo Da 2',cursive; font-size:1.7rem; font-weight:800; text-align:center; margin-bottom:28px; color:#1A2332; }
  .brand span { color:#FF6B00; }
  .form-control:focus { border-color:#FF6B00; box-shadow:0 0 0 3px rgba(255,107,0,.15); }
  .btn-login { background:#FF6B00; border:none; color:#fff; font-weight:700; padding:12px; border-radius:10px; }
  .btn-login:hover { background:#E55A00; color:#fff; }
  .input-group-text { background:#f8fafc; border-color:#dee2e6; }
</style>
</head>
<body>
<div class="container">
  <div class="login-card mx-auto">
    <div class="brand">🎁 Rangpuria<span>Parcel</span></div>
    <h6 class="text-center text-muted mb-4">Admin Panel Login</h6>
    <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
          <input type="email" name="email" class="form-control" required placeholder="admin@rangpuriaparcel.com">
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
          <input type="password" name="password" class="form-control" required placeholder="Password">
        </div>
      </div>
      <button type="submit" class="btn btn-login w-100 btn-lg">
        <i class="fas fa-sign-in-alt me-2"></i>Sign In to Admin
      </button>
    </form>
    <p class="text-center text-muted small mt-4 mb-0">
      <a href="<?= defined('SITE_URL') ? SITE_URL : '../' ?>" class="text-muted"><i class="fas fa-arrow-left me-1"></i>Back to Store</a>
    </p>
  </div>
</div>
</body>
</html>
