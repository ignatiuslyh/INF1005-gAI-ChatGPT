<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$u = find_user_by_id($id);
if (!$u) { flash_set('danger', 'Profile not found.'); header('Location: dashboard.php'); exit; }
$pets = user_pets($id);

require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center">
  <h2>Profile</h2>
  <a class="btn btn-outline-secondary" href="dashboard.php">Back</a>
</div>

<div class="card shadow-sm mt-3">
  <div class="card-body d-flex gap-3 align-items-center">
    <?php if (!empty($u['profile_photo'])): ?>
      <img class="profile-img" src="<?= h($u['profile_photo']) ?>" alt="Profile photo">
    <?php else: ?>
      <div class="border rounded-circle d-inline-flex align-items-center justify-content-center" style="width:120px;height:120px;">
        <span class="text-muted">No photo</span>
      </div>
    <?php endif; ?>
    <div>
      <h4 class="mb-1"><?= h($u['name'] ?: $u['username']) ?></h4>
      <div class="text-muted">@<?= h($u['username']) ?></div>
      <div class="small mt-2">
        <?= $u['email'] ? 'Email: ' . h($u['email']) . '<br>' : '' ?>
        <?= $u['phone'] ? 'Phone: ' . h($u['phone']) : '' ?>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mt-3">
  <div class="card-body">
    <h5>Pets (<?= count($pets) ?>)</h5>
    <?php if (!$pets): ?>
      <p class="text-muted mb-0">No pets listed.</p>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($pets as $p): ?>
          <div class="col-md-6 col-lg-4">
            <div class="border rounded p-3 h-100">
              <div class="d-flex gap-3 align-items-center">
                <?php if (!empty($p['pet_photo'])): ?>
                  <img class="pet-img" src="<?= h($p['pet_photo']) ?>" alt="Pet">
                <?php else: ?>
                  <div class="border rounded d-flex align-items-center justify-content-center pet-img">
                    <span class="text-muted small">No photo</span>
                  </div>
                <?php endif; ?>
                <div>
                  <div class="fw-semibold"><?= h($p['pet_name']) ?></div>
                  <div class="text-muted small"><?= h($p['breed'] ?: 'Unknown breed') ?></div>
                  <?php if ($p['age'] !== ''): ?><div class="text-muted small"><?= h($p['age']) ?> yrs</div><?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>