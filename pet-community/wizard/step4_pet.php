<?php
require_once __DIR__ . '/../includes/functions.php';
$wiz = $_SESSION['wizard'] ?? null;
if (!$wiz) { header('Location: step1_account.php'); exit; }

$pets = $wiz['pets'] ?? [];
$errors = [];

function normalize_age(string $s): string {
  $s = trim($s);
  if ($s === '') return '';
  if (!preg_match('/^\d{1,2}$/', $s)) return '';
  $n = (int)$s;
  if ($n < 0 || $n > 40) return '';
  return (string)$n;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();

  if (isset($_POST['prev'])) { header('Location: step3_photo.php'); exit; }

  // remove a pet row
  if (isset($_POST['remove_idx'])) {
    $idx = (int)$_POST['remove_idx'];
    if (isset($pets[$idx])) {
      if (!empty($pets[$idx]['pet_photo'])) delete_file_if_exists($pets[$idx]['pet_photo']);
      array_splice($pets, $idx, 1);
      $_SESSION['wizard']['pets'] = $pets;
    }
    header('Location: step4_pet.php'); exit;
  }

  // add pet
  if (isset($_POST['add_pet'])) {
    $pet_name = trim($_POST['pet_name'] ?? '');
    $breed    = trim($_POST['breed'] ?? '');
    $age      = normalize_age((string)($_POST['age'] ?? ''));

    if ($pet_name === '') $errors[] = 'Pet name is required to add a pet.';
    if ($age === '' && trim((string)($_POST['age'] ?? '')) !== '') $errors[] = 'Pet age must be a number (0–40).';

    $photoRel = '';
    if (!empty($_FILES['pet_photo']) && $_FILES['pet_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
      [$ok, $relative, $msg] = save_image_upload('pet_photo', PET_UPLOAD_DIR);
      if (!$ok) $errors[] = $msg;
      else $photoRel = $relative;
    }

    if (!$errors) {
      $pets[] = ['pet_name'=>$pet_name,'breed'=>$breed,'age'=>$age,'pet_photo'=>$photoRel];
      $_SESSION['wizard']['pets'] = $pets;
      header('Location: step4_pet.php'); exit;
    }
  }

  // continue to confirm
  if (isset($_POST['next'])) {
    // Allow zero pets, but you can enforce at least one by uncommenting:
    // if (count($pets) === 0) $errors[] = 'Please add at least one pet.';
    if (!$errors) { header('Location: step5_confirm.php'); exit; }
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="wizard-steps mb-3 text-muted">Step 4 of 5 — Pet Info</div>
<h2>Add your pets</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Add a pet</h5>
        <form class="needs-validation" method="post" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Pet name</label>
            <input class="form-control" name="pet_name" required>
            <div class="invalid-feedback">Pet name is required.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Breed (optional)</label>
            <input class="form-control" name="breed">
          </div>
          <div class="mb-3">
            <label class="form-label">Age (years, optional)</label>
            <input class="form-control" name="age" inputmode="numeric" pattern="\d{1,2}">
          </div>
          <div class="mb-3">
            <label class="form-label">Pet photo (optional)</label>
            <input class="form-control" type="file" name="pet_photo" accept="image/*">
          </div>
          <button class="btn btn-success" name="add_pet" value="1">Add Pet</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Current pets (<?= count($pets) ?>)</h5>

        <?php if (!$pets): ?>
          <p class="text-muted mb-0">No pets added yet.</p>
        <?php else: ?>
          <div class="list-group">
            <?php foreach ($pets as $i => $p): ?>
              <div class="list-group-item d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                  <?php if (!empty($p['pet_photo'])): ?>
                    <img class="pet-img" src="../<?= h($p['pet_photo']) ?>" alt="Pet">
                  <?php else: ?>
                    <div class="border rounded d-flex align-items-center justify-content-center pet-img">
                      <span class="text-muted small">No photo</span>
                    </div>
                  <?php endif; ?>
                  <div>
                    <div class="fw-semibold"><?= h($p['pet_name']) ?></div>
                    <div class="small text-muted">
                      <?= h($p['breed'] ?: 'Unknown breed') ?><?= $p['age'] !== '' ? ' • ' . h($p['age']) . ' yrs' : '' ?>
                    </div>
                  </div>
                </div>

                <form method="post">
                  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                  <button class="btn btn-outline-danger btn-sm" name="remove_idx" value="<?= $i ?>">Remove</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<form method="post" class="mt-4">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div class="d-flex justify-content-between">
    <button class="btn btn-outline-secondary" name="prev" value="1">Previous</button>
    <button class="btn btn-primary" name="next" value="1">Next</button>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>