<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['wizard']);
$_SESSION['wizard'] = [
  'account' => [],
  'personal' => [],
  'profile_photo' => '',
  'pets' => [] // array of pets
];
header('Location: wizard/step1_account.php');
exit;