<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php?role=admin');
    exit;
}

function admin_flash($key, $message = '') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if ($message !== '') {
        $_SESSION['admin_flash'][$key] = $message;
        return;
    }
    $msg = $_SESSION['admin_flash'][$key] ?? '';
    unset($_SESSION['admin_flash'][$key]);
    return $msg;
}

function admin_current_user() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return [
        'admin_id' => $_SESSION['admin_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
    ];
}
?>