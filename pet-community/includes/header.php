<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
$flash = flash_get();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php"><?= h(APP_NAME) ?></a>
    <div class="d-flex gap-2">
      <?php if ($user): ?>
        <a class="btn btn-outline-light btn-sm" href="dashboard.php">Dashboard</a>
        <a class="btn btn-outline-light btn-sm" href="edit_profile.php">Edit Profile</a>
        <a class="btn btn-warning btn-sm" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm" href="register_start.php">Join</a>
        <a class="btn btn-outline-light btn-sm" href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container py-4">
  <?php if ($flash): ?>
    <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['msg']) ?></div>
  <?php endif; ?>