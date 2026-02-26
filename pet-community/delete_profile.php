<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$me = current_user();
$uid = (int)$me['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();

  // Load
  $users = read_csv_assoc(USERS_CSV);
  $pets  = read_csv_assoc(PETS_CSV);

  // Delete photos
  delete_file_if_exists($me['profile_photo'] ?? '');
  foreach ($pets as $p) {
    if ((int)$p['user_id'] === $uid) {
      delete_file_if_exists($p['pet_photo'] ?? '');
    }
  }

  // Filter out rows
  $users = array_values(array_filter($users, fn($u) => (int)$u['id'] !== $uid));
  $pets  = array_values(array_filter($pets, fn($p) => (int)$p['user_id'] !== $uid));

  // Write back
  write_csv_assoc(USERS_CSV, $users, ['id','username','password_hash','name','email','phone','profile_photo','created_at','updated_at']);
  write_csv_assoc(PETS_CSV,  $pets,  ['pet_id','user_id','pet_name','breed','age','pet_photo']);

  // Logout
  session_destroy();
  session_start();
  flash_set('info', 'Your profile has been deleted.');
  header('Location: index.php'); exit;
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="text-danger">Delete Profile</h2>
<div class="alert alert-warning">
  This will permanently delete your account and all pet entries. This cannot be undone.
</div>

<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="edit_profile.php">Cancel</a>
    <button class="btn btn-danger">Yes, delete my profile</button>
  </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>