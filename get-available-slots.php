<?php
session_start();
require_once __DIR__ . '/config/database.php';
header('Content-Type: application/json');

if (!isset($_SESSION['patient_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to view available slots.']);
    exit();
}

$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$date      = trim($_GET['date'] ?? '');

if ($doctor_id <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode(['success' => false, 'message' => 'Invalid doctor or date.']);
    exit();
}

$conn = get_db_connection();

$chk = $conn->prepare('SELECT doctor_id FROM doctors WHERE doctor_id = ? LIMIT 1');
$chk->bind_param('i', $doctor_id);
$chk->execute();
$chk->store_result();
if ($chk->num_rows === 0) {
    $chk->close();
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'Doctor not found.']);
    exit();
}
$chk->close();

$slots = care_get_available_slots($conn, $doctor_id, $date);
$conn->close();

$out = array_map(function ($s) {
    return ['value' => $s, 'label' => date('h:i A', strtotime($s))];
}, $slots);

echo json_encode(['success' => true, 'slots' => $out]);
