<?php
require_once __DIR__ . '/includes/functions.php';
session_destroy();
session_start();
flash_set('info', 'Logged out.');
header('Location: index.php');
exit;