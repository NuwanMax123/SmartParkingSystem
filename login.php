<?php
session_start();
require 'includes/db.php';

// Already logged in? go straight to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Admin Login';
$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') $errors[] = 'Username is required.';
    if ($password === '') $errors[] = 'Password is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT admin_id, username, password FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}

include 'includes/header.php';
?>

<section class="sps-login-section">
  <div class="sps-login-card reveal">

    <div class="sps-login-brand">
      <span class="sps-logo-box"><i class="bi bi-p-square-fill"></i></span>
      <div class="sps-brand-text">
        <span class="sps-brand-title">Smart Parking System</span>
        <span class="sps-brand-sub">Admin Panel</span>
      </div>
    </div>

    <h4 class="sps-login-heading">Sign in to your account</h4>

    <?php if (!empty($errors)): ?>
      <div class="sps-booking-errors">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
          <?php foreach ($errors as $err): ?>
            <div><?php echo htmlspecialchars($err); ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
      <div class="sps-form-row">
        <label class="sps-form-label">Username</label>
        <input type="text" name="username" class="sps-form-input" placeholder="admin" value="<?php echo htmlspecialchars($username); ?>" required autofocus>
      </div>
      <div class="sps-form-row">
        <label class="sps-form-label">Password</label>
        <input type="password" name="password" id="password" class="sps-form-input" placeholder="••••••••" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-sps-primary sps-booking-submit">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
      </button>
    </form>

    <a href="index.php" class="sps-login-back"><i class="bi bi-arrow-left"></i> Back to Home</a>

  </div>
</section>

<?php include 'includes/footer.php'; ?>