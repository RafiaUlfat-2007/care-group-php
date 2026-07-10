<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: preventions.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM preventions WHERE prevention_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'Prevention record deleted successfully.');
    header('Location: preventions.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to delete prevention record.');
header('Location: preventions.php');
exit();
