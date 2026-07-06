<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$apiKey = $_GET['key'] ?? '';
if ($apiKey !== 'sps2026parking') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$plateNumber = trim($_GET['plate'] ?? '');
if ($plateNumber === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Plate number required']);
    exit;
}

$stmt = $pdo->prepare("SELECT booking_id, slot_id FROM bookings WHERE vehicle_number = ? AND status = 'Booked' ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$plateNumber]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if ($booking) {
    $pdo->prepare("UPDATE bookings SET status = 'Active' WHERE booking_id = ?")->execute([$booking['booking_id']]);
    $pdo->prepare("UPDATE parking_slots SET slot_status = 'Occupied' WHERE slot_id = ?")->execute([$booking['slot_id']]);
    echo json_encode(['gate' => 'open', 'message' => 'Booking found, gate opening']);
} else {
    echo json_encode(['gate' => 'closed', 'message' => 'No booking found for this plate']);
}