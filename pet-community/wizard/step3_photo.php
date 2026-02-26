<?php
require_once __DIR__ . '/../includes/functions.php';
$wiz = $_SESSION['wizard'] ?? null;
if (!$wiz || empty($wiz['personal']['name'])) { header('Location: step2_personal.php'); exit; }

$errors = [];
$currentPhoto = $wiz['profile_photo'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();

  if (isset($_POST['prev'])) {
    header('Location: step2_personal.php'); exit;
  }

  // Photo is optional, but if uploaded validate/save
  if (!empty($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    [$ok, $relative, $msg] = save_image_upload('profile_photo', PROFILE_UPLOAD_DIR);
    if (!$ok) $errors[] = $msg;
    else {
      // delete previous temp photo if any
      delete_file_if_exists($currentPhoto);
      $_SESSION['wizard']['profile_photo'] = $relative;
      $currentPhoto = $relative;
    }
  }

  if (!$errors) {
    header('Location: step4_pet.php'); exit;
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="wizard-steps mb-3 text-muted">Step 3 of 5 — Profile Photo</div>
<h2>Profile photo (optional)</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card">
      <div class="card-body text-center">
        <?php if ($currentPhoto): ?>
          <img class="profile-img mb-3" src="../<?= h($currentPhoto) ?>" alt="Profile photo">
        <?php else: ?>
          <div class="border rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:120px;height:120px;">
            <span class="text-muted">No photo</span>
          </div>
        <?php endif; ?>
        <div class="text-muted small">JPG/PNG/WebP, up to 2MB.</div>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
      <div class="mb-3">
        <label class="form-label">Upload photo</label>
        <input class="form-control" type="file" name="profile_photo" accept="image/*">
      </div>
      <div class="d-flex justify-content-between">
        <button class="btn btn-outline-secondary" name="prev" value="1">Previous</button>
        <button class="btn btn-primary">Next</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>