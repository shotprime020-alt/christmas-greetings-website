<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$dataDir = __DIR__ . '/data';
$uploadDir = __DIR__ . '/uploads';
$file = $dataDir . '/messages.json';

function respond(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
function clean_text(string $value, int $max): string {
    $value = trim(strip_tags($value));
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    return mb_substr($value, 0, $max, 'UTF-8');
}
if (!is_dir($dataDir) || !is_dir($uploadDir) || !is_file($file)) {
    respond(500, ['ok'=>false, 'error'=>'The site is not fully configured.']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $items = json_decode((string)file_get_contents($file), true);
    if (!is_array($items)) $items = [];
    // Newest first; keep the public wall manageable.
    usort($items, fn($a,$b) => strcmp((string)($b['created_at']??''), (string)($a['created_at']??'')));
    respond(200, ['ok'=>true, 'messages'=>array_slice($items, 0, 60)]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    respond(405, ['ok'=>false, 'error'=>'Method not allowed.']);
}

$name = clean_text((string)($_POST['name'] ?? ''), 60);
$location = clean_text((string)($_POST['location'] ?? ''), 80);
$message = clean_text((string)($_POST['message'] ?? ''), 600);
if ($name === '' || $message === '') respond(422, ['ok'=>false, 'error'=>'Please enter your name and message.']);
if (strlen($message) < 2) respond(422, ['ok'=>false, 'error'=>'Please write a little more in your greeting.']);

$photoUrl = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $upload = $_FILES['photo'];
    if ($upload['error'] !== UPLOAD_ERR_OK) respond(400, ['ok'=>false, 'error'=>'The photo upload did not complete.']);
    if ($upload['size'] > 5 * 1024 * 1024) respond(413, ['ok'=>false, 'error'=>'Please choose a photo smaller than 5 MB.']);
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($upload['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!isset($allowed[$mime]) || @getimagesize($upload['tmp_name']) === false) {
        respond(415, ['ok'=>false, 'error'=>'Please upload a valid JPG, PNG, or WEBP image.']);
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($upload['tmp_name'], $uploadDir . '/' . $filename)) {
        respond(500, ['ok'=>false, 'error'=>'Could not save your photo. Please try again.']);
    }
    $photoUrl = 'uploads/' . $filename;
}

$entry = [
    'id' => bin2hex(random_bytes(8)),
    'name' => $name,
    'location' => $location,
    'message' => $message,
    'photo' => $photoUrl,
    'created_at' => gmdate('c')
];
$fp = fopen($file, 'c+');
if (!$fp) respond(500, ['ok'=>false, 'error'=>'Could not save your greeting.']);
flock($fp, LOCK_EX);
$contents = stream_get_contents($fp);
$items = json_decode($contents ?: '[]', true);
if (!is_array($items)) $items = [];
array_unshift($items, $entry);
ftruncate($fp, 0);
rewind($fp);
fwrite($fp, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);
respond(201, ['ok'=>true, 'message'=>'Your greeting has been shared.']);
