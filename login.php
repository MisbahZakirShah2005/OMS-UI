<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$flash = get_flash();
$tenant = strtolower(trim($_GET['tenant'] ?? ($_SESSION['tenant'] ?? '')));

$company = null;

if ($tenant !== '') {
    $stmt = $pdo->prepare("
        SELECT id, company_name, subdomain, db_name
        FROM companies
        WHERE subdomain = ? AND status = 'active'
        LIMIT 1
    ");
    $stmt->execute([$tenant]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($company) {
        $_SESSION['tenant'] = $company['subdomain'];
    } else {
        set_flash('error', 'Invalid company/store.');
        redirect(BASE_URL . '/index.php');
    }
} else {
    set_flash('error', 'Please find your company first.');
    redirect(BASE_URL . '/index.php');
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <?php include 'partials/head.php'; ?>
  <title>Login - OMS Platform</title>
</head>
<body>

<div class="auth-container">

  <div class="auth-left">
    <div class="brand-logo">
      <span class="brand-logo-text">OMS <span>Platform</span></span>
    </div>

    <div class="brand-content">
      <div class="brand-badge">Trusted by Businesses</div>
      <p class="brand-heading">Business Solution</p>
      <h1 class="brand-tagline">
        Welcome back.<br>
        Manage your store<br>
        <span>with confidence.</span>
      </h1>
    </div>
  </div>

  <div class="auth-right">
    <div class="form-card">

      <?php if ($company): ?>
        <div class="tenant-info" style="margin-bottom:15px; padding:10px; background:#f1f5f9; border-radius:8px;">
          <strong>Store:</strong> <?= htmlspecialchars($company['company_name']) ?>
          <br>
          <small><?= htmlspecialchars($company['subdomain']) ?>.<?= htmlspecialchars(ROOT_DOMAIN) ?></small>
        </div>
      <?php endif; ?>

      <div class="form-header">
        <h2 class="form-title">Welcome Back</h2>
        <p class="form-subtitle">Sign in to your account to manage your orders.</p>
      </div>

      <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'alert-success visible' : 'alert-error visible'; ?>">
          <?= $flash['message']; ?>
        </div>
      <?php else: ?>
        <div class="alert" style="display:none;"></div>
      <?php endif; ?>

      <form id="loginForm" method="POST" action="<?= BASE_URL ?>/modules/auth/login-handler.php">

        <input type="hidden" name="tenant" value="<?= htmlspecialchars($tenant); ?>">

        <div class="form-group">
          <label class="form-label" for="loginEmail">Email Address</label>
          <div class="input-wrapper">
            <span class="input-icon">✉️</span>
            <input
              type="email"
              id="loginEmail"
              name="email"
              class="form-control has-left-icon"
              placeholder="you@company.com"
              value="<?= htmlspecialchars(old('email')); ?>"
              required
            >
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="loginPassword">Password</label>
          <div class="input-wrapper">
            <span class="input-icon">🔑</span>
            <input
              type="password"
              id="loginPassword"
              name="password"
              class="form-control has-left-icon"
              placeholder="Enter your password"
              required
            >
          </div>
        </div>

        <div style="margin:12px 0;">
          <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="remember_me" value="1">
            <span>Remember me</span>
          </label>
        </div>

        <button type="submit" class="btn btn-primary">
          Login
        </button>

      </form>

      <div class="form-footer">
        Don't have an account?
        <a href="<?= BASE_URL ?>/registration.php">Create your store →</a>
      </div>

    </div>
  </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/auth.js"></script>

</body>
</html>