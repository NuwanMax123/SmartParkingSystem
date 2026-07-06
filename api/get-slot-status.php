<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$slotRows = $pdo->query("SELECT slot_number, slot_status FROM parking_slots ORDER BY slot_id ASC")->fetchAll(PDO::FETCH_ASSOC);
$slots = array_map(function ($r) {
    $status = trim($r['slot_status']);
    return [
        'slot_number' => $r['slot_number'],
        'status'      => $status !== '' ? $status : 'Occupied',
    ];
}, $slotRows);

$totalSlots = count($slots);
$available  = count(array_filter($slots, fn($s) => $s['status'] === 'Available'));
$occupied   = count(array_filter($slots, fn($s) => in_array($s['status'], ['Occupied', 'Reserved'])));

echo json_encode([
    'slots'     => $slots,
    'total'     => $totalSlots,
    'available' => $available,
    'occupied'  => $occupied,
    'availablePercent' => $totalSlots > 0 ? round($available / $totalSlots * 100) : 0,
    'occupiedPercent'  => $totalSlots > 0 ? round($occupied / $totalSlots * 100) : 0,
]);