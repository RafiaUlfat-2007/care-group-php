<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function require_admin_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../login.php?role=admin');
        exit();
    }
}

function current_admin($conn) {
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    $stmt = $conn->prepare('SELECT admin_id, username, email, is_active, created_at FROM admins WHERE admin_id = ? LIMIT 1');
    $stmt->bind_param('i', $_SESSION['admin_id']);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $admin ?: null;
}

function admin_flash($key) {
    if (!function_exists('flash')) {
        return '';
    }
    return flash($key);
}

function get_site_settings() {
    $conn = get_db_connection();
    // Ensure table exists before querying to avoid fatal errors if table removed
    $res = $conn->query("SHOW TABLES LIKE 'settings'");
    if (!$res || $res->num_rows === 0) {
        return [];
    }
    $stmt = $conn->prepare('SELECT * FROM settings LIMIT 1');
    if ($stmt) {
        $stmt->execute();
        $settings = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $settings ?: [];
    }
    return [];
}

if (!defined('SITE_UPLOAD_DIR')) define('SITE_UPLOAD_DIR', __DIR__ . '/../uploads/site/');
if (!defined('SITE_UPLOAD_URL')) define('SITE_UPLOAD_URL', 'uploads/site/');
