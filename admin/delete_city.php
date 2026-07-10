<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: cities.php?error=' . urlencode('Invalid city selected.'));
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM cities WHERE city_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    header('Location: cities.php?success=' . urlencode('City deleted successfully.'));
    exit();
}
$stmt->close();
header('Location: cities.php?error=' . urlencode('Unable to delete city.'));
exit();
