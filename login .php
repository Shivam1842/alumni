<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');

$email = clean($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

$errors = [];
if ($e = validate_email($email))    $errors[] = $e;
if ($e = validate_password($pass))  $errors[] = $e;

if ($errors) {
    $_SESSION['flash_error'] = implode(' ', $errors);
    redirect('index.php?auth=login');
}

// Prepared statement — prevents SQL injection
$stmt = $conn->prepare("SELECT id, first_name, last_name, email, graduation_year, password
                        FROM alumni_reg WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
    $_SESSION['flash_error'] = "Invalid email or password.";
    redirect('index.php?auth=login');
}

$user = $res->fetch_assoc();
if (!password_verify($pass, $user['password'])) {
    $_SESSION['flash_error'] = "Invalid email or password.";
    redirect('index.php?auth=login');
}

// ─── Success: create session & redirect ──────────────────────────────
session_regenerate_id(true);
$_SESSION['user_id']    = (int)$user['id'];
$_SESSION['user_name']  = $user['first_name'] . ' ' . $user['last_name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['flash_success'] = "Welcome back, " . htmlspecialchars($user['first_name']) . "!";

redirect('dashboard.php');
?>
