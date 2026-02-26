<?php
require_once __DIR__ . '/../includes/functions.php';
unset($_SESSION['wizard']);
flash_set('info', 'Onboarding canceled.');
header('Location: index.php');
exit;