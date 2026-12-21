<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['result' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userId = $input['userId'] ?? '';
$key = $input['key'] ?? '';
$secret = $input['secret'] ?? '';
$payload = $input['payload'] ?? [];

if (!$userId || !$key || !$secret || !is_array($payload)) {
    http_response_code(400);
    echo json_encode(['result' => 'error', 'message' => 'Parameter API belum lengkap']);
    exit;
}

$sign = md5($userId . $key . $secret);
$postData = array_merge([
    'link' => 'https://portalpulsa.com/api/connect/',
    'userid' => $userId,
    'key' => $key,
    'sign' => $sign
], $payload);

$ch = curl_init('https://portalpulsa.com/api/connect/');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($postData),
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true
]);
$resp = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    http_response_code(502);
    echo json_encode(['result' => 'error', 'message' => 'Curl error: ' . $err]);
    exit;
}

echo $resp;
