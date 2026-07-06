<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$apiKey = $_GET['key'] ?? '';
if ($apiKey !== 'sps2026parking') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$deviceName = $_GET['device'] ?? '';
$status = $_GET['status'] ?? 'Active';

$allowedDevices = ['Entrance Gate Sensor', 'Exit Gate Sensor', 'Slot Sensor Array (1-20)', 'Entrance Barrier Motor', 'Exit Barrier Motor'];
if (!in_array($deviceName, $allowedDevices) || !in_array($status, ['Active', 'Degraded', 'Offline'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid device or status']);
    exit;
}

$stmt = $pdo->prepare("UPDATE device_status SET status = ?, last_ping = NOW() WHERE device_name = ?");
$stmt->execute([$status, $deviceName]);

echo json_encode(['success' => true]);