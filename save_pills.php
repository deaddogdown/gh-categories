<?php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid JSON payload']));
}

$clean = [];
foreach ($data as $item) {
    if (is_string($item) && $item !== '') $clean[] = $item;
}
$clean = array_values(array_unique($clean));

$json = json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
if (file_put_contents(__DIR__ . '/pill.json', $json) === false) {
    http_response_code(500);
    exit(json_encode(['error' => 'Could not write pill.json']));
}
echo $json;