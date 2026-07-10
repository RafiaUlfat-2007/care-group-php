<?php
// =====================================================================
// CARE Group — Single shared database configuration
// Both the public site AND the doctor panel use this file now.
// =====================================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'care_db');

// Upload paths (used by patient + doctor profile photo uploads)
if (!defined('PATIENT_UPLOAD_DIR')) define('PATIENT_UPLOAD_DIR', __DIR__ . '/../uploads/patients/');
if (!defined('PATIENT_UPLOAD_URL')) define('PATIENT_UPLOAD_URL', 'uploads/patients/');
if (!defined('DOCTOR_UPLOAD_DIR'))  define('DOCTOR_UPLOAD_DIR',  __DIR__ . '/../uploads/doctors/');
if (!defined('DOCTOR_UPLOAD_URL'))  define('DOCTOR_UPLOAD_URL',  'uploads/doctors/');

date_default_timezone_set('Asia/Karachi');

function get_db_connection() {
    static $conn = null;
    if ($conn !== null) return $conn;

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    if (!$conn->set_charset('utf8mb4')) {
        die('Error loading character set utf8mb4: ' . $conn->error);
    }
    return $conn;
}

// Tiny escape helper used by both panels
if (!function_exists('e')) {
    function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

// Flash message helper
if (!function_exists('flash')) {
    function flash($key, $msg = '') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($msg !== '') { $_SESSION['flash'][$key] = $msg; return ''; }
        $out = $_SESSION['flash'][$key] ?? '';
        unset($_SESSION['flash'][$key]);
        return $out;
    }
}

/**
 * Handle a profile-photo upload. Returns the new filename on success,
 * the existing $current value on no-upload, or false on error (with $error set).
 */
function handle_photo_upload($field, $targetDir, $prefix, $current, &$error) {
    if (empty($_FILES[$field]['name'])) return $current;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) { $error = 'Upload failed.'; return false; }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        $error = 'Photo must be JPG, PNG, GIF, or WEBP.'; return false;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $error = 'Photo must be under 2 MB.'; return false;
    }
    if (!is_dir($targetDir)) @mkdir($targetDir, 0755, true);
    $newName = $prefix . uniqid() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $targetDir . $newName)) {
        $error = 'Could not save uploaded photo.'; return false;
    }
    if ($current && file_exists($targetDir . $current)) @unlink($targetDir . $current);
    return $newName;
}

// =====================================================================
// Doctor schedule / time-slot helpers
// Shared by the doctor availability panel (creates the weekly template)
// and the patient booking page (turns the template into bookable slots).
// =====================================================================

/** Map a Y-m-d date string to the Mon..Sun code used in doctor_schedules. */
if (!function_exists('care_day_code')) {
    function care_day_code($date) {
        $map = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
        $ts = strtotime((string)$date);
        if ($ts === false) return '';
        $n = (int)date('N', $ts); // 1 (Mon) .. 7 (Sun)
        return $map[$n - 1];
    }
}

/** Full label for a day code, e.g. 'Mon' -> 'Monday'. */
if (!function_exists('care_day_label')) {
    function care_day_label($code) {
        $labels = [
            'Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday',
            'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday', 'Sun' => 'Sunday',
        ];
        return $labels[$code] ?? $code;
    }
}

/** Split a start..end TIME range into discrete bookable slot start times. */
if (!function_exists('care_generate_time_slots')) {
    function care_generate_time_slots($start, $end, $durationMinutes) {
        $slots = [];
        $durationMinutes = (int)$durationMinutes;
        $cursor = strtotime((string)$start);
        $endTs  = strtotime((string)$end);
        if ($cursor === false || $endTs === false || $durationMinutes <= 0) return $slots;
        while (($cursor + $durationMinutes * 60) <= $endTs) {
            $slots[] = date('H:i:s', $cursor);
            $cursor += $durationMinutes * 60;
        }
        return $slots;
    }
}

/**
 * Get the bookable time slots for a doctor on a specific date:
 * every slot generated from that weekday's active schedule rows,
 * minus any time already taken by a non-cancelled/rejected appointment.
 */
if (!function_exists('care_get_available_slots')) {
    function care_get_available_slots($conn, $doctorId, $date) {
        $dayCode = care_day_code($date);
        if ($dayCode === '') return [];

        $slots = [];
        $stmt = $conn->prepare('SELECT start_time, end_time, slot_duration_minutes FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? AND is_active = 1');
        $stmt->bind_param('is', $doctorId, $dayCode);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            foreach (care_generate_time_slots($row['start_time'], $row['end_time'], $row['slot_duration_minutes']) as $s) {
                $slots[$s] = true;
            }
        }
        $stmt->close();

        if (empty($slots)) return [];

        // Remove slots already booked (any status except Cancelled/Rejected).
        $booked = $conn->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status NOT IN ('Cancelled','Rejected')");
        $booked->bind_param('is', $doctorId, $date);
        $booked->execute();
        $bres = $booked->get_result();
        while ($b = $bres->fetch_assoc()) {
            unset($slots[$b['appointment_time']]);
        }
        $booked->close();

        // Drop slots already in the past if the date is today.
        if ($date === date('Y-m-d')) {
            $now = date('H:i:s');
            foreach (array_keys($slots) as $s) {
                if ($s <= $now) unset($slots[$s]);
            }
        }

        $out = array_keys($slots);
        sort($out);
        return $out;
    }
}
