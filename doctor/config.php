<?php
// =====================================================================
// CARE Group — Doctor panel config wrapper
// Thin include around the shared /config/database.php so every file
// inside /doctor can simply do: require_once __DIR__ . '/config.php';
// =====================================================================

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';

/** Redirect to login unless a doctor is signed in. Call at top of any protected doctor page. */
function require_doctor_login() {
    if (empty($_SESSION['doctor_id'])) {
        header('Location: login.php');
        exit();
    }
}

/** Fetch the logged-in doctor's full row, or null. */
function current_doctor($conn) {
    if (empty($_SESSION['doctor_id'])) return null;
    $stmt = $conn->prepare('SELECT * FROM doctors WHERE doctor_id = ? LIMIT 1');
    $stmt->bind_param('i', $_SESSION['doctor_id']);
    $stmt->execute();
    $doc = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $doc ?: null;
}

/** Public URL for a doctor's profile photo, or a sensible fallback. */
function doctor_photo_url($doctor) {
    $photo = $doctor['profile_photo'] ?? '';
    if ($photo && file_exists(DOCTOR_UPLOAD_DIR . $photo)) {
        return '../' . DOCTOR_UPLOAD_URL . $photo;
    }
    return '../images/patient_placeholder.jpg';
}
