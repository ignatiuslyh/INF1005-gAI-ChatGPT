<?php
require_once __DIR__ . '/../includes/functions.php';
$wiz = $_SESSION['wizard'] ?? null;
if (!$wiz || empty($wiz['account']['username']) || empty($wiz['personal']['name'])) {
  header('Location: step1_account.php'); exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();

  if (isset($_POST['prev'])) { header('Location: step4_pet.php'); exit; }

  // Save to CSV
  $users = read_csv_assoc(USERS_CSV);
  $petsRows = read_csv_assoc(PETS_CSV);

  $username = $wiz['account']['username'];
  if (find_user_by_username($username)) {
    $errors[] = 'Username was taken while you were onboarding. Please restart.';
  } else {
    $uid = next_id($users, 'id');
    $now = date('c');

    $profilePhoto = $wiz['profile_photo'] ?? '';
    $passwordHash = password_hash($wiz['account']['password'], PASSWORD_DEFAULT);

    $newUser = [
      'id' => (string)$uid,
      'username' => $username,
      'password_hash' => $passwordHash,
      'name' => $wiz['personal']['name'] ?? '',
      'email' => $wiz['personal']['email'] ?? '',
      'phone' => $wiz['personal']['phone'] ?? '',
      'profile_photo' => $profilePhoto,
      'created_at' => $now,
      'updated_at' => $now
    ];
    $users[] = $newUser;

    // Persist pets
    $pets = $wiz['pets'] ?? [];
    $nextPetId = next_id($petsRows, 'pet_id');
    foreach ($pets as $p) {
      $petsRows[] = [
        'pet_id' => (string)$nextPetId++,
        'user_id' => (string)$uid,
        'pet_name' => $p['pet_name'] ?? '',
        'breed' => $p['breed'] ?? '',
        'age' => $p['age'] ?? '',
        'pet_photo' => $p['pet_photo'] ?? ''
      ];
    }

    // Write back
    write_csv_assoc(USERS_CSV, $users, ['id','username','password_hash','name','email','phone','profile_photo','created_at','updated_at']);
    write_csv_assoc(PETS_CSV, $petsRows, ['pet_id','user_id','pet_name','breed','age','pet_photo']);

    // Login user and clear wizard (keep photos as they are now "owned")
    $_SESSION['user_id'] = $uid;
    unset($_SESSION['wizard']);

    flash_set('success', 'Profile created! Welcome to the community.');
    header('Location: ../dashboard.php'); exit;
  }
}

require_once __DIR__ . '/../includes/header.php';

$account = $wiz['account'];
$personal = $wiz['personal'];
$profilePhoto = $wiz['profile_photo'] ?? '';
$pets = $wiz['pets'] ?? [];
?>
<div class="wizard-steps mb-3 text-muted">Step 5 of 5 — Confirm & Save</div>
<h2>Confirm your details</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Account</h5>
        <div><span class="text-muted">Username:</span> <?= h($account['username']) ?></div>
        <div class="text-muted small">Password is set (hidden).</div>
      </div>
    </div>

    <div class="card shadow-sm mt-3">
      <div class="card-body">
        <h5>Personal</h5>
        <div><span class="text-muted">Name:</span> <?= h($personal['name'] ?? '') ?></div>
        <div><span class="text-muted">Email:</span> <?= h($personal['email'] ?? '') ?></div>
        <div><span class="text-muted">Phone:</span> <?= h($personal['phone'] ?? '') ?></div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Profile Photo</h5>
        <?php if ($profilePhoto): ?>
          <img class="profile-img" src="../<?= h($profilePhoto) ?>" alt="Profile photo">
        <?php else: ?>
          <div class="text-muted">No profile photo.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card shadow-sm mt-3">
      <div class="card-body">
        <h5>Pets (<?= count($pets) ?>)</h5>
        <?php if (!$pets): ?>
          <div class="text-muted">No pets added.</div>
        <?php else: ?>
          <ul class="mb-0">
            <?php foreach ($pets as $p): ?>
              <li><?= h($p['pet_name'] ?? '') ?> — <?= h($p['breed'] ?: 'Unknown breed') ?><?= ($p['age'] ?? '') !== '' ? ' (' . h($p['age']) . ' yrs)' : '' ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<form method="post" class="mt-4">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div class="d-flex justify-content-between">
    <button class="btn btn-outline-secondary" name="prev" value="1">Previous</button>
    <button class="btn btn-primary">Save & Finish</button>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>