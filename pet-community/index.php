<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="row g-4 align-items-center">
  <div class="col-md-7">
    <h1 class="mb-3">Welcome to <?= h(APP_NAME) ?> 🐾</h1>
    <p class="lead">Join the community, create your profile, add your pets, and meet other pet lovers.</p>
    <div class="d-flex gap-2">
      <a class="btn btn-primary" href="register_start.php">Start Onboarding</a>
      <a class="btn btn-outline-secondary" href="login.php">Login</a>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>What you can do</h5>
        <ul class="mb-0">
          <li>Create a profile with photo</li>
          <li>Add pet details and pet photos</li>
          <li>Browse other member profiles</li>
          <li>Edit your info anytime (username stays fixed)</li>
          <li>Delete your profile</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>