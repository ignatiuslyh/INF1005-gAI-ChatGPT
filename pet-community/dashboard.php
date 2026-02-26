<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$me = current_user();
$profiles = all_profiles();
require_once __DIR__ . '/includes/header.php';
?>
<h2>Community Profiles</h2>
<p class="text-muted">You’re logged in as <strong><?= h($me['username']) ?></strong>.</p>

<div class="row g-4">
  <?php foreach ($profiles as $p): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body text-center">
          <?php if (!empty($p['profile_photo'])): ?>
            <img class="profile-img mb-3" src="<?= h($p['profile_photo']) ?>" alt="Profile photo">
          <?php else: ?>
            <div class="border rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:120px;height:120px;">
              <span class="text-muted">No photo</span>
            </div>
          <?php endif; ?>
          <h5 class="mb-1"><?= h($p['name'] ?: $p['username']) ?></h5>
          <div class="text-muted small">@<?= h($p['username']) ?></div>
          <a class="btn btn-outline-primary btn-sm mt-3" href="profile.php?id=<?= (int)$p['id'] ?>">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>