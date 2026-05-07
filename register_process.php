<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');

$first = clean($_POST['first_name'] ?? '');
$last  = clean($_POST['last_name']  ?? '');
$email = clean($_POST['email']      ?? '');
$year  = clean($_POST['graduation_year'] ?? '');
$pass  = $_POST['password'] ?? '';

$errors = [];
if ($e = validate_name($first, 'First name')) $errors[] = $e;
if ($e = validate_name($last,  'Last name'))  $errors[] = $e;
if ($e = validate_email($email))              $errors[] = $e;
if ($e = validate_year($year))                $errors[] = $e;
if ($e = validate_password($pass))            $errors[] = $e;

// Duplicate email check
if (!$errors) {
    $check = $conn->prepare("SELECT id FROM alumni_reg WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $errors[] = "An account with this email already exists.";
    }
}

if ($errors) {
    $_SESSION['flash_error'] = implode(' ', $errors);
    redirect('index.php?auth=register');
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO alumni_reg (first_name, last_name, email, graduation_year, password)
                        VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssis", $first, $last, $email, $year, $hash);

if (!$stmt->execute()) {
    $_SESSION['flash_error'] = "Registration failed. Please try again.";
    redirect('index.php?auth=register');
}

// Auto-login after registration
session_regenerate_id(true);
$_SESSION['user_id']    = $stmt->insert_id;
$_SESSION['user_name']  = "$first $last";
$_SESSION['user_email'] = $email;
$_SESSION['flash_success'] = "🎓 Welcome to the network, " . htmlspecialchars($first) . "!";

redirect('dashboard.php');
?>
