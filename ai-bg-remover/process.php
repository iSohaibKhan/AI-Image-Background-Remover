<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

function respondError(string $msg) {
  http_response_code(400);
  echo json_encode(["success" => false, "error" => $msg]);
  exit;
}

$mode = $_POST['mode'] ?? null;
if (!$mode) respondError("Missing mode.");

$MAX_FILE_MB = 5;
$MAX_FILE_BYTES = $MAX_FILE_MB * 1024 * 1024;
$MAX_BULK = 5;

function callApiFiles(array $filePaths): array {
  $all = [];
  foreach ($filePaths as $path) {
    $ch = curl_init(apiEndpointFiles());
    $cfile = new CURLFile($path, mime_content_type($path), basename($path));
    $post = ['image' => $cfile];

    curl_setopt_array($ch, [
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => $post,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT => 120,
    ]);

    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err) throw new Exception("cURL error: $err");
    if ($status < 200 || $status >= 300) throw new Exception("API HTTP $status: $raw");

    $json = json_decode($raw, true);
    if (!is_array($json)) throw new Exception("Invalid JSON from API.");
    $all[] = $json;
  }
  return $all;
}

function callApiUrls(array $urls): array {
  $payload = json_encode(['image_urls' => array_values($urls)]);
  $ch = curl_init(apiEndpointUrls());
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
      'Content-Type: application/json',
      'X-API-KEY: ' . BGREMOVER_API_KEY,
    ],
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 180,
  ]);

  $raw = curl_exec($ch);
  $err = curl_error($ch);
  $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($err) throw new Exception("cURL error: $err");
  if ($status < 200 || $status >= 300) throw new Exception("API HTTP $status: $raw");

  $json = json_decode($raw, true);
  if (!is_array($json)) throw new Exception("Invalid JSON from API.");
  return $json;
}

/* ========== MODE: SINGLE ========== */
if ($mode === 'single') {
  if (!isset($_FILES['image'])) respondError("No file uploaded.");

  $f = $_FILES['image'];
  if ($f['error'] !== UPLOAD_ERR_OK) respondError("Upload error ({$f['error']}).");
  if ($f['size'] > $MAX_FILE_BYTES) respondError("File too large. Max {$MAX_FILE_MB} MB.");

  try {
    $results = callApiFiles([$f['tmp_name']]);
  } catch (Exception $e) {
    respondError($e->getMessage());
  }

  $cards = [];
  foreach ($results as $res) {
    $cards[] = [
      'original' => $res['original_filenames'][0] ?? 'uploaded.jpg',
      'result'   => isset($res['result_paths'][0]) ? resultImageHttpUrl($res['result_paths'][0]) : null,
      'mask'     => isset($res['mask_paths'][0]) ? maskHttpUrl($res['mask_paths'][0]) : null,
      'thumb'    => isset($res['thumbnail_paths'][0]) ? thumbHttpUrl($res['thumbnail_paths'][0]) : null,
      'time'     => $res['processing_time'] ?? null
    ];
  }

  echo json_encode(["success" => true, "mode" => "single", "data" => $cards]);
  exit;
}

/* ========== MODE: BULK ========== */
if ($mode === 'bulk') {
  if (!isset($_FILES['images'])) respondError("No files uploaded.");
  $files = $_FILES['images'];
  $n = is_array($files['name']) ? count($files['name']) : 0;
  if ($n === 0) respondError("No files selected.");
  if ($n > $MAX_BULK) respondError("Too many files. Max $MAX_BULK.");

  $paths = [];
  $names = [];
  for ($i = 0; $i < $n; $i++) {
    if ($files['error'][$i] !== UPLOAD_ERR_OK) respondError("Upload error on file #".($i+1)." ({$files['error'][$i]}).");
    if ($files['size'][$i] > $MAX_FILE_BYTES) respondError("File #".($i+1)." is too large. Max {$MAX_FILE_MB} MB.");
    $paths[] = $files['tmp_name'][$i];
    $names[] = $files['name'][$i];
  }

  try {
    $responses = callApiFiles($paths);
  } catch (Exception $e) {
    respondError($e->getMessage());
  }

  $cards = [];
  foreach ($responses as $idx => $res) {
    $cards[] = [
      'original' => $names[$idx] ?? 'uploaded',
      'result'   => isset($res['result_paths'][0]) ? resultImageHttpUrl($res['result_paths'][0]) : null,
      'mask'     => isset($res['mask_paths'][0]) ? maskHttpUrl($res['mask_paths'][0]) : null,
      'thumb'    => isset($res['thumbnail_paths'][0]) ? thumbHttpUrl($res['thumbnail_paths'][0]) : null,
      'time'     => $res['processing_time'] ?? null
    ];
  }

  echo json_encode(["success" => true, "mode" => "bulk", "data" => $cards]);
  exit;
}

/* ========== MODE: URLS ========== */
if ($mode === 'urls') {
  $raw = trim($_POST['image_urls'] ?? '');
  if ($raw === '') respondError("No URLs provided.");
  $urls = array_values(array_filter(array_map('trim', preg_split('/\R+/', $raw))));
  if (count($urls) > 10) respondError("Too many URLs. Max 10.");

  try {
    $res = callApiUrls($urls);
  } catch (Exception $e) {
    respondError($e->getMessage());
  }

  $cards = [];
  if (isset($res[0]) && is_array($res[0]) && isset($res[0]['result_path'])) {
    foreach ($res as $row) {
      $cards[] = [
        'source' => $row['image_url'] ?? '',
        'result' => isset($row['result_path']) ? resultImageHttpUrl($row['result_path']) : null,
        'mask'   => isset($row['mask_path']) ? maskHttpUrl($row['mask_path']) : null,
        'thumb'  => isset($row['thumbnail_path']) ? thumbHttpUrl($row['thumbnail_path']) : null,
      ];
    }
  } else {
    $result_paths = $res['result_paths'] ?? [];
    $mask_paths   = $res['mask_paths'] ?? [];
    $thumb_paths  = $res['thumbnail_paths'] ?? [];
    $original     = $res['original_urls'] ?? [];

    $count = max(count($result_paths), count($original));
    for ($i = 0; $i < $count; $i++) {
      $cards[] = [
        'source' => $original[$i] ?? 'URL',
        'result' => isset($result_paths[$i]) ? resultImageHttpUrl($result_paths[$i]) : null,
        'mask'   => isset($mask_paths[$i]) ? maskHttpUrl($mask_paths[$i]) : null,
        'thumb'  => isset($thumb_paths[$i]) ? thumbHttpUrl($thumb_paths[$i]) : null,
      ];
    }
  }

  echo json_encode(["success" => true, "mode" => "urls", "data" => $cards]);
  exit;
}

respondError("Unknown mode.");
