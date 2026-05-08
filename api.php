<?php
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing id parameter']);
    exit;
}

$id = (int)$_GET['id'];
$slowMode = isset($_GET['slow']) && $_GET['slow'] == 1;

// Имитация задержки БД
$delay = $slowMode ? rand(180, 220) : rand(10, 50); // в мс
usleep($delay * 1000);

echo json_encode([
    'id' => $id,
    'data' => "User data for id $id",
    'delay_ms' => $delay,
    'timestamp' => microtime(true)
]);