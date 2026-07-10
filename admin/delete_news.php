<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: news.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('DELETE FROM news WHERE news_id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    flash('success', 'News article deleted successfully.');
    header('Location: news.php');
    exit();
}
$stmt->close();
flash('error', 'Unable to delete news article.');
header('Location: news.php');
exit();
