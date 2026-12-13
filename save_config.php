<?php
// save_config.php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || empty($data['username'])) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid payload']));
}

$username = preg_replace('/[^a-zA-Z0-9-]/', '', $data['username']); // sanitize

$json = json_encode(['username' => $username], JSON_PRETTY_PRINT);
if (file_put_contents(__DIR__ . '/config.json', $json) === false) {
    http_response_code(500);
    exit(json_encode(['error' => 'Could not write config.json']));
}
echo $json;