<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$me = current_user();
$uid = (int)$me['id'];

$users = read_csv_assoc(USERS_CSV);
$petsRows = read_csv_assoc(PETS_CSV);

$errors = [];

function update_user_rows(array &$users, int $uid, array $patch): void {
  foreach ($users as &$u) {
    if ((int)$u['id'] === $uid) {
      foreach ($patch as $k => $v) $u[$k] = $v;
      break;
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();

  // Update personal fields
  if (isset($_POST['save_profile'])) {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
    if ($phone !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $phone)) $errors[] = 'Invalid phone.';

    $newProfilePhoto = $me['profile_photo'] ?? '';

    if (!empty($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
      [$ok, $relative, $msg] = save_image_upload('profile_photo', PROFILE_UPLOAD_DIR);
      if (!$ok) $errors[] = $msg;
      else {
        // delete old profile photo
        delete_file_if_exists($newProfilePhoto);
        $newProfilePhoto = $relative;
      }
    }

    if (!$errors) {
      update_user_rows($users, $uid, [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'profile_photo' => $newProfilePhoto,
        'updated_at' => date('c')
      ]);
      write_csv_assoc(USERS_CSV, $users, ['id','username','password_hash','name','email','phone','profile_photo','created_at','updated_at']);
      flash_set('success', 'Profile updated.');
      header('Location: edit_profile.php'); exit;
    }
  }

  // Change password
  if (isset($_POST['change_password'])) {
    $p1 = (string)($_POST['new_password'] ?? '');
    $p2 = (string)($_POST['new_password2'] ?? '');
    if (strlen($p1) < 6) $errors[] = 'New password must be at least 6 characters.';
    if ($p1 !== $p2) $errors[] = 'New passwords do not match.';
    if (!$errors) {
      foreach ($users as &$u) {
        if ((int)$u['id'] === $uid) {
          $u['password_hash'] = password_hash($p1, PASSWORD_DEFAULT);
          $u['updated_at'] = date('c');
          break;
        }
      }
      write_csv_assoc(USERS_CSV, $users, ['id','username','password_hash','name','email','phone','profile_photo','created_at','updated_at']);
      flash_set('success', 'Password changed.');
      header('Location: edit_profile.php'); exit;
    }
  }

  // Add pet
  if (isset($_POST['add_pet'])) {
    $pet_name = trim($_POST['pet_name'] ?? '');
    $breed    = trim($_POST['breed'] ?? '');
    $age      = trim($_POST['age'] ?? '');

    if ($pet_name === '') $errors[] = 'Pet name is required.';
    if ($age !== '' && (!preg_match('/^\d{1,2}$/', $age) || (int)$age > 40)) $errors[] = 'Age must be 0–40.';

    $photoRel = '';
    if (!empty($_FILES['pet_photo']) && $_FILES['pet_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
      [$ok, $relative, $msg] = save_image_upload('pet_photo', PET_UPLOAD_DIR);
      if (!$ok) $errors[] = $msg;
      else $photoRel = $relative;
    }

    if (!$errors) {
      $pid = next_id($petsRows, 'pet_id');
      $petsRows[] = [
        'pet_id' => (string)$pid,
        'user_id' => (string)$uid,
        'pet_name' => $pet_name,
        'breed' => $breed,
        'age' => $age,
        'pet_photo' => $photoRel
      ];
      write_csv_assoc(PETS_CSV, $petsRows, ['pet_id','user_id','pet_name','breed','age','pet_photo']);
      flash_set('success', 'Pet added.');
      header('Location: edit_profile.php'); exit;
    }
  }

  // Delete pet
  if (isset($_POST['delete_pet_id'])) {
    $delId = (int)$_POST['delete_pet_id'];
    $newPets = [];
    foreach ($petsRows as $p) {
      if ((int)$p['pet_id'] === $delId && (int)$p['user_id'] === $uid) {
        delete_file_if_exists($p['pet_photo'] ?? '');
        continue;
      }
      $newPets[] = $p;
    }
    $petsRows = $newPets;
    write_csv_assoc(PETS_CSV, $petsRows, ['pet_id','user_id','pet_name','breed','age','pet_photo']);
    flash_set('info', 'Pet removed.');
    header('Location: edit_profile.php'); exit;
  }
}

$me = current_user(); // refresh after updates
$myPets = user_pets($uid);

require_once __DIR__ . '/includes/header.php';
?>
<h2>Edit Profile</h2>
<p class="text-muted">Username can’t be changed: <strong>@<?= h($me['username']) ?></strong></p>

<?php if ($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Profile</h5>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" required value="<?= h($me['name'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" value="<?= h($me['email'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input class="form-control" name="phone" value="<?= h($me['phone'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Profile photo</label>
            <input class="form-control" type="file" name="profile_photo" accept="image/*">
            <div class="form-text">Leave empty to keep current.</div>
          </div>
          <button class="btn btn-primary" name="save_profile" value="1">Save Profile</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm mt-3">
      <div class="card-body">
        <h5>Change Password</h5>
        <form method="post">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">New password</label>
            <input class="form-control" type="password" name="new_password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm new password</label>
            <input class="form-control" type="password" name="new_password2" required>
          </div>
          <button class="btn btn-outline-primary" name="change_password" value="1">Change Password</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm mt-3 border-danger">
      <div class="card-body">
        <h5 class="text-danger">Delete Profile</h5>
        <p class="text-muted">This removes your account and all pet info permanently.</p>
        <a class="btn btn-danger" href="delete_profile.php">Delete my profile</a>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Your Pets</h5>

        <?php if (!$myPets): ?>
          <p class="text-muted">No pets yet.</p>
        <?php else: ?>
          <div class="list-group mb-3">
            <?php foreach ($myPets as $p): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                  <?php if (!empty($p['pet_photo'])): ?>
                    <img class="pet-img" src="<?= h($p['pet_photo']) ?>" alt="Pet">
                  <?php else: ?>
                    <div class="border rounded d-flex align-items-center justify-content-center pet-img">
                      <span class="text-muted small">No photo</span>
                    </div>
                  <?php endif; ?>
                  <div>
                    <div class="fw-semibold"><?= h($p['pet_name']) ?></div>
                    <div class="text-muted small"><?= h($p['breed'] ?: 'Unknown breed') ?><?= $p['age'] !== '' ? ' • ' . h($p['age']) . ' yrs' : '' ?></div>
                  </div>
                </div>
                <form method="post">
                  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                  <button class="btn btn-outline-danger btn-sm" name="delete_pet_id" value="<?= (int)$p['pet_id'] ?>">Remove</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <hr>
        <h6>Add a new pet</h6>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <div class="mb-2">
            <label class="form-label">Pet name</label>
            <input class="form-control" name="pet_name" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Breed</label>
            <input class="form-control" name="breed">
          </div>
          <div class="mb-2">
            <label class="form-label">Age</label>
            <input class="form-control" name="age" inputmode="numeric" pattern="\d{1,2}">
          </div>
          <div class="mb-3">
            <label class="form-label">Pet photo</label>
            <input class="form-control" type="file" name="pet_photo" accept="image/*">
          </div>
          <button class="btn btn-success" name="add_pet" value="1">Add Pet</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>