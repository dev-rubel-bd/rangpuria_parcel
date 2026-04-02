<?php
// pages/register.php
require_once '../includes/functions.php';
startSession();
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $db = getDB();
        $check = $db->prepare('SELECT id FROM users WHERE email=:e');
        $check->execute([':e' => $email]);
        if ($check->fetch()) {
            $error = 'Email already registered. <a href="login.php">Login instead</a>';
        } else {
            $db->prepare('INSERT INTO users (name,email,phone,password) VALUES (:n,:e,:p,:pw)')
               ->execute([':n'=>$name,':e'=>$email,':p'=>$phone,':pw'=>hashPassword($password)]);
            $uid = $db->lastInsertId();
            $_SESSION['user_id'] = $uid;
            $_SESSION['user_name'] = $name;
            header('Location: ' . SITE_URL);
            exit;
        }
    }
}
$pageTitle = 'Register — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<section class="py-5">
  <div class="auth-card">
    <div class="auth-logo">
      <h3 class="fw-bold">🎁 Create Account</h3>
      <p class="text-muted">Join Rangpuria Parcel today</p>
    </div>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" class="needs-validation" novalidate>
      <div class="mb-3">
        <label class="form-label fw-semibold">Full Name *</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-user"></i></span>
          <input type="text" name="name" class="form-control" required placeholder="Your full name">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Address *</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-envelope"></i></span>
          <input type="email" name="email" class="form-control" required placeholder="your@email.com">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Phone Number</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-phone"></i></span>
          <input type="tel" name="phone" class="form-control" placeholder="01XXXXXXXXX">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Password *</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          <input type="password" name="password" class="form-control" required minlength="6" placeholder="Minimum 6 characters">
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Confirm Password *</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          <input type="password" name="confirm_password" class="form-control" required placeholder="Repeat your password">
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 btn-lg">Create Account <i class="fas fa-arrow-right ms-1"></i></button>
    </form>
    <hr class="my-4">
    <p class="text-center mb-0">Already have an account? <a href="login.php" class="fw-bold">Sign in</a></p>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
