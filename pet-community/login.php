<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  $u = find_user_by_username($username);
  if (!$u || !password_verify($password, $u['password_hash'])) {
    flash_set('danger', 'Invalid username or password.');
  } else {
    $_SESSION['user_id'] = (int)$u['id'];
    flash_set('success', 'Welcome back!');
    header('Location: dashboard.php'); exit;
  }
}

require_once __DIR__ . '/includes/header.php';
?>
<h2>Login</h2>
<form class="needs-validation" method="post" novalidate>
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" name="username" required>
    <div class="invalid-feedback">Enter your username.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" required>
    <div class="invalid-feedback">Enter your password.</div>
  </div>
  <button class="btn btn-primary">Login</button>
  <a class="btn btn-link" href="register_start.php">New here? Join</a>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>