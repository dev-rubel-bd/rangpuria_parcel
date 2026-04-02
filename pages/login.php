<?php
// pages/login.php
require_once '../includes/functions.php';
startSession();
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE email=:e AND is_active=1');
    $stmt->execute([':e' => $email]);
    $user = $stmt->fetch();
    if ($user && verifyPassword($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $redirect = $_GET['redirect'] ?? SITE_URL;
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
$pageTitle = 'Login — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<section class="py-5">
  <div class="auth-card">
    <div class="auth-logo">
      <h3 class="fw-bold">🎁 Rangpuria<span class="text-primary">Parcel</span></h3>
      <p class="text-muted">Sign in to your account</p>
    </div>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" class="needs-validation" novalidate>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 btn-lg">Sign In <i class="fas fa-arrow-right ms-1"></i></button>
    </form>
    <hr class="my-4">
    <p class="text-center mb-0">Don't have an account? <a href="register.php" class="fw-bold">Register here</a></p>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
