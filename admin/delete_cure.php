<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: cures.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM cures WHERE cure_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'Cure record deleted successfully.');
    header('Location: cures.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to delete cure record.');
header('Location: cures.php');
exit();
