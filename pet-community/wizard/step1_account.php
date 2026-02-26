<?php
require_once __DIR__ . '/../includes/functions.php';

$wiz = $_SESSION['wizard'] ?? null;
if (!$wiz) { header('Location: ../register_start.php'); exit; }

$errors = [];
$account = $wiz['account'] ?? ['username'=>'','password'=>'','password2'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  $password2 = (string)($_POST['password2'] ?? '');

  if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
    $errors[] = 'Username must be 3–20 chars (letters/numbers/underscore).';
  } elseif (find_user_by_username($username)) {
    $errors[] = 'That username is already taken.';
  }

  if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $password2) $errors[] = 'Passwords do not match.';

  if (!$errors) {
    $_SESSION['wizard']['account'] = [
      'username' => $username,
      // store plain in session only until confirmation
      'password' => $password
    ];
    header('Location: step2_personal.php'); exit;
  } else {
    $account = ['username'=>$username,'password'=>'','password2'=>''];
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="wizard-steps mb-3 text-muted">Step 1 of 5 — Account</div>
<h2>Create your account</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<form class="needs-validation" method="post" novalidate>
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" name="username" required value="<?= h($account['username'] ?? '') ?>" autocomplete="off">
    <div class="form-text">Letters, numbers, underscore. 3–20 chars.</div>
    <div class="invalid-feedback">Enter a valid username.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" required>
    <div class="invalid-feedback">Enter a password (6+ chars).</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input class="form-control" type="password" name="password2" required>
    <div class="invalid-feedback">Confirm your password.</div>
  </div>

  <div class="d-flex justify-content-between">
    <a class="btn btn-outline-secondary" href="cancel.php">Cancel</a>
    <button class="btn btn-primary">Next</button>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>