<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$url = $_GET['url'] ?? '';
if (!$url) {
    json_response(['success' => false, 'error' => 'URL required'], 400);
}

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$html = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

json_response([
    'success' => true,
    'url' => $url,
    'status' => $status,
    'html' => $html
]);
