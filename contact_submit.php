<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? 'General Inquiry');
$message = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '') {
    $errors[] = 'Full name is required.';
} elseif (strlen($name) > 150) {
    $errors[] = 'Full name must be 150 characters or fewer.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}
if ($phone === '') {
    $errors[] = 'Phone number is required.';
} elseif (!preg_match('/^[\d\s\+\-]{7,30}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}
if ($subject === '') {
    $subject = 'General Inquiry';
} elseif (mb_strlen($subject) > 150) {
    $errors[] = 'Subject must be 150 characters or fewer.';
}
if ($message === '') {
    $errors[] = 'Message cannot be empty.';
} elseif (mb_strlen($message) > 2000) {
    $errors[] = 'Message must be 2000 characters or fewer.';
}

if ($errors) {
    $_SESSION['contact_error'] = implode(' ', $errors);
    header('Location: contact.php');
    exit;
}

require_once __DIR__ . '/config/database.php';
$conn = get_db_connection();
$stmt = $conn->prepare('INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
if ($stmt) {
    $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
    $success = $stmt->execute();
    $stmt->close();
} else {
    $success = false;
}
$conn->close();

if (!$success) {
    $_SESSION['contact_error'] = 'Unable to save your message at this time. Please try again later.';
    header('Location: contact.php');
    exit;
}

$_SESSION['contact_success'] = 'Thank you! Your message was sent successfully and saved to our system.';
header('Location: contact.php');
exit;
