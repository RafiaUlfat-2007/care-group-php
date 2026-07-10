<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = $_GET['action'] ?? '';
if ($id <= 0 || !in_array($action, ['cancel', 'complete'], true)) {
    flash('error', 'Invalid appointment action.');
    header('Location: appointments.php');
    exit();
}

$status = $action === 'complete' ? 'Completed' : 'Cancelled';
$conn = get_db_connection();
$stmt = $conn->prepare('UPDATE appointments SET status = ? WHERE appointment_id = ?');
$stmt->bind_param('si', $status, $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'Appointment status updated successfully.');
    header('Location: appointments.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to update appointment status.');
header('Location: appointments.php');
exit();
