<?php
require 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'error' => 'Invalid request']); exit;
}

$first   = clean($_POST['first_name'] ?? $_POST['fname'] ?? '');
$last    = clean($_POST['last_name']  ?? $_POST['lname'] ?? '');
$email   = clean($_POST['email']      ?? '');
$subject = clean($_POST['subject']    ?? '');
$message = clean($_POST['message']    ?? '');

$errors = [];
if ($e = validate_name($first, 'First name')) $errors[] = $e;
if ($e = validate_name($last,  'Last name'))  $errors[] = $e;
if ($e = validate_email($email))              $errors[] = $e;
if ($message === '' || strlen($message) < 5)  $errors[] = "Message must be at least 5 characters.";
if (strlen($message) > 2000)                  $errors[] = "Message is too long (max 2000 chars).";
if (strlen($subject) > 100)                   $errors[] = "Subject is too long.";

if ($errors) {
    echo json_encode(['ok' => false, 'error' => implode(' ', $errors)]); exit;
}

// Make sure table exists (one-time safety)
$conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(60) NOT NULL,
    last_name  VARCHAR(60) NOT NULL,
    email      VARCHAR(254) NOT NULL,
    subject    VARCHAR(120) NULL,
    message    TEXT NOT NULL,
    user_id    INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$uid = $_SESSION['user_id'] ?? null;
$stmt = $conn->prepare("INSERT INTO contact_messages
    (first_name, last_name, email, subject, message, user_id)
    VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $first, $last, $email, $subject, $message, $uid);

if ($stmt->execute()) {
    echo json_encode(['ok' => true, 'msg' => 'Thanks! Your message has been received.']);
} else {
    echo json_encode(['ok' => false, 'error' => 'Could not save your message. Try again later.']);
}
?>
