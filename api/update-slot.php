<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$apiKey = $_GET['key'] ?? '';
if ($apiKey !== 'sps2026parking') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$slotNumber = $_GET['slot'] ?? '';
$status     = $_GET['status'] ?? '';

if ($slotNumber === '' || !in_array($status, ['Available', 'Occupied'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid parameters']);
    exit;
}

$stmt = $pdo->prepare("UPDATE parking_slots SET slot_status = ? WHERE slot_number = ?");
$stmt->execute([$status, $slotNumber]);

echo json_encode(['success' => true, 'slot' => $slotNumber, 'status' => $status]);