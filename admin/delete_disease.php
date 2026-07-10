<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: diseases.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM diseases WHERE disease_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'Disease record deleted successfully.');
    header('Location: diseases.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to delete disease record.');
header('Location: diseases.php');
exit();
