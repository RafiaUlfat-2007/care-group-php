<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    flash('error', 'Invalid doctor selected.');
    header('Location: doctors.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM doctors WHERE doctor_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'Doctor deleted successfully.');
    header('Location: doctors.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to delete doctor.');
header('Location: doctors.php');
exit();
