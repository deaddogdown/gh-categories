<?php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid JSON payload']));
}

$payload = [
    'categories' => array_values($data['categories'] ?? []),
    'assignments' => is_array($data['assignments'] ?? null) ? $data['assignments'] : new stdClass(),
];

$json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
if (file_put_contents(__DIR__ . '/cat.json', $json) === false) {
    http_response_code(500);
    exit(json_encode(['error' => 'Could not write cat.json']));
}

echo $json;
