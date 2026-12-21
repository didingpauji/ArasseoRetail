<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$storageFile = __DIR__ . '/kasirpro_db.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($storageFile)) {
        echo json_encode(['status' => 'empty', 'data' => null]);
        exit;
    }
    $raw = file_get_contents($storageFile);
    $decoded = json_decode($raw, true);
    echo json_encode(['status' => 'ok', 'data' => $decoded]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $payload = json_decode($input, true);
    if (!is_array($payload) || !isset($payload['data'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid payload']);
        exit;
    }
    $encoded = json_encode($payload['data'], JSON_UNESCAPED_UNICODE);
    file_put_contents($storageFile, $encoded, LOCK_EX);
    echo json_encode(['status' => 'ok']);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
