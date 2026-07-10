<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    flash('error', 'Invalid patient selected.');
    header('Location: patients.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM patients WHERE patient_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'Patient deleted successfully.');
    header('Location: patients.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to delete patient.');
header('Location: patients.php');
exit();
