<?php
// db_config.php — central DB connection + session bootstrap
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "college_nitte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// ─── Validation helpers ──────────────────────────────────────────────
function clean($v) { return trim($v ?? ''); }

function validate_name($name, $label = 'Name') {
    $name = clean($name);
    if ($name === '')                              return "$label is required.";
    if (strlen($name) < 2 || strlen($name) > 50)   return "$label must be 2–50 characters.";
    if (!preg_match("/^[A-Za-z][A-Za-z\s.'-]+$/", $name))
        return "$label may contain only letters, spaces, apostrophes, dots and hyphens.";
    return null; // valid
}

function validate_email($email) {
    $email = clean($email);
    if ($email === '')                              return "Email is required.";
    if (strlen($email) > 254)                       return "Email is too long.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "Enter a valid email address.";
    return null;
}

function validate_password($pw) {
    if (strlen($pw ?? '') < 6) return "Password must be at least 6 characters.";
    return null;
}

function validate_year($y) {
    if (!ctype_digit((string)$y)) return "Graduation year is required.";
    $y = (int)$y;
    if ($y < 1950 || $y > (int)date('Y') + 1) return "Enter a valid graduation year.";
    return null;
}

function redirect($url) { header("Location: $url"); exit; }
function require_login() {
    if (empty($_SESSION['user_id'])) redirect('index.php?auth=login&msg=' . urlencode('Please log in first.'));
}
?>
