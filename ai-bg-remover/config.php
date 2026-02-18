<?php
// ==== EDIT THESE ====
define('BGREMOVER_BASE_URL', 'https://bgremover.sellercave.com');
define('BGREMOVER_API_KEY', 'bcnCpHQNiBrPWwKWo1SlXoBMVheMfgzB'); // used for /v2/api/url only

// ==== DO NOT EDIT BELOW ====
function apiEndpointFiles(): string {
    return rtrim(BGREMOVER_BASE_URL, '/') . '/v2/api';
}
function apiEndpointUrls(): string {
    return rtrim(BGREMOVER_BASE_URL, '/') . '/v2/api/url';
}
function resultImageHttpUrl(string $result_path): string {
    // API returns filesystem-like paths. We need just the filename (uuid.png)
    $filename = basename($result_path);                  // e.g. 6e4c...c1.png
    return rtrim(BGREMOVER_BASE_URL, '/') . '/uploads/result/' . $filename;
}
function thumbHttpUrl(string $thumb_path): string {
    $filename = basename($thumb_path);
    return rtrim(BGREMOVER_BASE_URL, '/') . '/thumbnails/' . $filename;
}
function maskHttpUrl(string $mask_path): string {
    $filename = basename($mask_path);
    return rtrim(BGREMOVER_BASE_URL, '/') . '/uploads/mask/' . $filename;
}
