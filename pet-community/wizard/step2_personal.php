<?php
require_once __DIR__ . '/../includes/functions.php';
$wiz = $_SESSION['wizard'] ?? null;
if (!$wiz || empty($wiz['account']['username'])) { header('Location: step1_account.php'); exit; }

$personal = $wiz['personal'] ?? ['name'=>'','email'=>'','phone'=>''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();
  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');

  if ($name === '') $errors[] = 'Name is required.';
  if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid.';
  if ($phone !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $phone)) $errors[] = 'Phone format looks invalid.';

  if (!$errors) {
    $_SESSION['wizard']['personal'] = compact('name','email','phone');

    if (isset($_POST['prev'])) { header('Location: step1_account.php'); exit; }
    header('Location: step3_photo.php'); exit;
  } else {
    $personal = compact('name','email','phone');
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="wizard-steps mb-3 text-muted">Step 2 of 5 — Personal Info</div>
<h2>Your details</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form class="needs-validation" method="post" novalidate>
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input class="form-control" name="name" required value="<?= h($personal['name'] ?? '') ?>">
    <div class="invalid-feedback">Name is required.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Email (optional)</label>
    <input class="form-control" name="email" value="<?= h($personal['email'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Phone (optional)</label>
    <input class="form-control" name="phone" value="<?= h($personal['phone'] ?? '') ?>">
  </div>

  <div class="d-flex justify-content-between">
    <button class="btn btn-outline-secondary" name="prev" value="1">Previous</button>
    <button class="btn btn-primary">Next</button>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>