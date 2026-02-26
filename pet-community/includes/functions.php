<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function csrf_token(): string {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
  }
  return $_SESSION['csrf'];
}

function csrf_validate(): void {
  $token = $_POST['csrf'] ?? '';
  if (!$token || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    http_response_code(400);
    exit('Bad request (CSRF).');
  }
}

function read_csv_assoc(string $path): array {
  if (!file_exists($path)) return [];
  $fh = fopen($path, 'r');
  if (!$fh) return [];
  $header = fgetcsv($fh);
  if (!$header) { fclose($fh); return []; }
  $rows = [];
  while (($line = fgetcsv($fh)) !== false) {
    $row = [];
    foreach ($header as $i => $key) {
      $row[$key] = $line[$i] ?? '';
    }
    $rows[] = $row;
  }
  fclose($fh);
  return $rows;
}

function write_csv_assoc(string $path, array $rows, array $header): void {
  $fh = fopen($path, 'w');
  if (!$fh) { throw new RuntimeException("Unable to write $path"); }
  fputcsv($fh, $header);
  foreach ($rows as $r) {
    $line = [];
    foreach ($header as $k) { $line[] = $r[$k] ?? ''; }
    fputcsv($fh, $line);
  }
  fclose($fh);
}

function next_id(array $rows, string $key): int {
  $max = 0;
  foreach ($rows as $r) {
    $v = (int)($r[$key] ?? 0);
    if ($v > $max) $max = $v;
  }
  return $max + 1;
}

function find_user_by_username(string $username): ?array {
  $users = read_csv_assoc(USERS_CSV);
  foreach ($users as $u) {
    if (strcasecmp($u['username'], $username) === 0) return $u;
  }
  return null;
}

function find_user_by_id(int $id): ?array {
  $users = read_csv_assoc(USERS_CSV);
  foreach ($users as $u) {
    if ((int)$u['id'] === $id) return $u;
  }
  return null;
}

function require_login(): void {
  if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
  }
}

function current_user(): ?array {
  if (empty($_SESSION['user_id'])) return null;
  return find_user_by_id((int)$_SESSION['user_id']);
}

function save_image_upload(string $fileField, string $destDir): array {
  global $ALLOWED_IMAGE_MIME;

  if (empty($_FILES[$fileField]) || $_FILES[$fileField]['error'] === UPLOAD_ERR_NO_FILE) {
    return [false, '', 'No file uploaded.'];
  }
  $f = $_FILES[$fileField];

  if ($f['error'] !== UPLOAD_ERR_OK) return [false, '', 'Upload error.'];
  if ($f['size'] > MAX_UPLOAD_BYTES) return [false, '', 'File too large (max 2MB).'];

  $tmp = $f['tmp_name'];
  $mime = mime_content_type($tmp) ?: '';
  if (!in_array($mime, $ALLOWED_IMAGE_MIME, true)) {
    return [false, '', 'Invalid image type. Use JPG/PNG/WebP.'];
  }

  $ext = match ($mime) {
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    default => 'bin'
  };

  $name = bin2hex(random_bytes(16)) . '.' . $ext;
  $destPath = rtrim($destDir, '/') . '/' . $name;

  if (!move_uploaded_file($tmp, $destPath)) {
    return [false, '', 'Unable to save upload.'];
  }

  // Return relative path from project root
  $relative = str_replace(BASE_PATH . '/', '', $destPath);
  return [true, $relative, ''];
}

function delete_file_if_exists(string $relativePath): void {
  if (!$relativePath) return;
  $abs = BASE_PATH . '/' . ltrim($relativePath, '/');
  if (file_exists($abs) && is_file($abs)) {
    @unlink($abs);
  }
}

function user_pets(int $userId): array {
  $pets = read_csv_assoc(PETS_CSV);
  return array_values(array_filter($pets, fn($p) => (int)$p['user_id'] === $userId));
}

function all_profiles(): array {
  $users = read_csv_assoc(USERS_CSV);
  // hide password hashes for UI usage (still stored)
  foreach ($users as &$u) { unset($u['password_hash']); }
  return $users;
}

function flash_set(string $type, string $msg): void {
  $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function flash_get(): ?array {
  if (empty($_SESSION['flash'])) return null;
  $f = $_SESSION['flash'];
  unset($_SESSION['flash']);
  return $f;
}