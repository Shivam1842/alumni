<?php
require 'db_config.php';
require_login();

$uid = (int)$_SESSION['user_id'];
$errors = [];
$success = null;

// ─── Handle update ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = clean($_POST['first_name'] ?? '');
    $last  = clean($_POST['last_name']  ?? '');
    $email = clean($_POST['email']      ?? '');
    $year  = clean($_POST['graduation_year'] ?? '');
    $newPass = $_POST['new_password'] ?? '';

    if ($e = validate_name($first, 'First name')) $errors[] = $e;
    if ($e = validate_name($last,  'Last name'))  $errors[] = $e;
    if ($e = validate_email($email))              $errors[] = $e;
    if ($e = validate_year($year))                $errors[] = $e;
    if ($newPass !== '' && ($e = validate_password($newPass))) $errors[] = $e;

    // Email uniqueness (excluding self)
    if (!$errors) {
        $chk = $conn->prepare("SELECT id FROM alumni_reg WHERE email = ? AND id <> ? LIMIT 1");
        $chk->bind_param("si", $email, $uid);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) $errors[] = "That email is already in use.";
    }

    if (!$errors) {
        if ($newPass !== '') {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $up = $conn->prepare("UPDATE alumni_reg SET first_name=?, last_name=?, email=?, graduation_year=?, password=? WHERE id=?");
            $up->bind_param("sssisi", $first, $last, $email, $year, $hash, $uid);
        } else {
            $up = $conn->prepare("UPDATE alumni_reg SET first_name=?, last_name=?, email=?, graduation_year=? WHERE id=?");
            $up->bind_param("sssii", $first, $last, $email, $year, $uid);
        }
        if ($up->execute()) {
            $_SESSION['user_name']  = "$first $last";
            $_SESSION['user_email'] = $email;
            $success = "Profile updated successfully.";
        } else {
            $errors[] = "Update failed. Please try again.";
        }
    }
}

// ─── Load current data ───────────────────────────────────────────────
$stmt = $conn->prepare("SELECT first_name, last_name, email, graduation_year FROM alumni_reg WHERE id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile — Nitte Alumni</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,sans-serif;background:#f8f5ef;color:#0d1b2a;margin:0;padding:40px 20px;}
    .wrap{max-width:560px;margin:0 auto;background:#fff;padding:32px;border-radius:14px;box-shadow:0 8px 30px rgba(13,27,42,.08);}
    h1{margin:0 0 4px;font-size:1.6rem;}
    .sub{color:#64748b;margin-bottom:24px;font-size:.9rem;}
    label{display:block;font-size:.83rem;font-weight:600;margin:14px 0 6px;color:#334155;}
    input,select{width:100%;padding:10px 12px;border:1.5px solid #cbd5e1;border-radius:8px;font:inherit;}
    input:focus,select:focus{outline:none;border-color:#3b82f6;}
    .btn{margin-top:20px;background:#1a4f8a;color:#fff;border:none;padding:12px 22px;border-radius:8px;font-weight:600;cursor:pointer;}
    .btn:hover{background:#0d1b2a;}
    .alert{padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:.9rem;}
    .err{background:#fee2e2;color:#991b1b;}
    .ok{background:#dcfce7;color:#166534;}
    .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;}
    .top a{font-size:.85rem;color:#1a4f8a;text-decoration:none;}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <a href="index.php">← Back to site</a>
      <a href="logout.php">Log out</a>
    </div>
    <h1>My Profile</h1>
    <p class="sub">Signed in as <?= htmlspecialchars($_SESSION['user_email']) ?></p>

    <?php if ($errors): ?><div class="alert err"><?= htmlspecialchars(implode(' ', $errors)) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert ok"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" novalidate>
      <label>First Name</label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($me['first_name']) ?>" required>

      <label>Last Name</label>
      <input type="text" name="last_name" value="<?= htmlspecialchars($me['last_name']) ?>" required>

      <label>Email Address</label>
      <input type="email" name="email" value="<?= htmlspecialchars($me['email']) ?>" required>

      <label>Graduation Year</label>
      <input type="number" name="graduation_year" min="1950" max="<?= date('Y')+1 ?>"
             value="<?= htmlspecialchars($me['graduation_year']) ?>" required>

      <label>New Password <span style="font-weight:400;color:#64748b">(leave blank to keep current)</span></label>
      <input type="password" name="new_password" placeholder="••••••••">

      <button class="btn" type="submit">Save Changes</button>
    </form>
  </div>
</body>
</html>
