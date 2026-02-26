<?php
declare(strict_types=1);

session_start();

define('APP_NAME', 'Pet Lovers Community');

define('BASE_PATH', dirname(__DIR__));
define('DATA_DIR', BASE_PATH . '/data');
define('UPLOAD_DIR', BASE_PATH . '/uploads');
define('PROFILE_UPLOAD_DIR', UPLOAD_DIR . '/profiles');
define('PET_UPLOAD_DIR', UPLOAD_DIR . '/pets');

define('USERS_CSV', DATA_DIR . '/users.csv');
define('PETS_CSV', DATA_DIR . '/pets.csv');

define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024); // 2MB
$ALLOWED_IMAGE_MIME = ['image/jpeg', 'image/png', 'image/webp'];

date_default_timezone_set('Asia/Singapore');

function ensure_dirs_and_files(): void {
  foreach ([DATA_DIR, UPLOAD_DIR, PROFILE_UPLOAD_DIR, PET_UPLOAD_DIR] as $d) {
    if (!is_dir($d)) { mkdir($d, 0755, true); }
  }

  if (!file_exists(USERS_CSV)) {
    file_put_contents(USERS_CSV, "id,username,password_hash,name,email,phone,profile_photo,created_at,updated_at\n");
  }
  if (!file_exists(PETS_CSV)) {
    file_put_contents(PETS_CSV, "pet_id,user_id,pet_name,breed,age,pet_photo\n");
  }
}

ensure_dirs_and_files();