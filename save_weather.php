<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$input = file_get_contents('php://input');
if (empty($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'No data received']);
    exit();
}

$config = json_decode($input, true);
if ($config === null || empty($config['location'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON or missing location']);
    exit();
}

// Preserve the api_key already on disk - this form only ever submits a
// location, and overwriting the whole file would silently wipe the key.
$existing = [];
if (file_exists('weather-config.json')) {
    $existing = json_decode(file_get_contents('weather-config.json'), true) ?: [];
}
$existing['location'] = $config['location'];

$result = file_put_contents('weather-config.json', json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

if ($result === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to write file']);
    exit();
}

chmod('weather-config.json', 0666);

echo json_encode(['success' => true, 'message' => 'Weather location saved']);
?>
