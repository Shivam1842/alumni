<?php
require 'db_config.php';
require_login();

$uid = (int)$_SESSION['user_id'];

// Load current user
$stmt = $conn->prepare("SELECT first_name, last_name, email, graduation_year, created_at
                        FROM alumni_reg WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $uid);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();

// Stats
$total_alumni = (int)$conn->query("SELECT COUNT(*) AS c FROM alumni_reg")->fetch_assoc()['c'];
$same_year = 0;
if (!empty($me['graduation_year'])) {
    $s = $conn->prepare("SELECT COUNT(*) AS c FROM alumni_reg WHERE graduation_year = ? AND id <> ?");
    $s->bind_param("ii", $me['graduation_year'], $uid);
    $s->execute();
    $same_year = (int)$s->get_result()->fetch_assoc()['c'];
}

// Recent alumni
$recent = $conn->query("SELECT first_name, last_name, graduation_year, created_at
                        FROM alumni_reg ORDER BY created_at DESC LIMIT 5");

$flash_success = $_SESSION['flash_success'] ?? null;
$flash_error   = $_SESSION['flash_error']   ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard — Nitte Alumni</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    *{box-sizing:border-box;}
    body{font-family:system-ui,sans-serif;background:#f8f5ef;color:#0d1b2a;margin:0;}
    header{background:#0d1b2a;color:#fff;padding:18px 32px;display:flex;justify-content:space-between;align-items:center;}
    header h1{margin:0;font-size:1.2rem;}
    header nav a{color:#fff;text-decoration:none;margin-left:18px;font-size:.9rem;opacity:.85;}
    header nav a:hover{opacity:1;}
    .wrap{max-width:1000px;margin:32px auto;padding:0 20px;}
    .hero{background:linear-gradient(135deg,#1a4f8a,#0d1b2a);color:#fff;padding:32px;border-radius:14px;margin-bottom:24px;}
    .hero h2{margin:0 0 6px;font-size:1.6rem;}
    .hero p{margin:0;opacity:.85;}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-bottom:24px;}
    .card{background:#fff;padding:22px;border-radius:12px;box-shadow:0 4px 18px rgba(13,27,42,.06);}
    .card .num{font-size:2rem;font-weight:700;color:#1a4f8a;}
    .card .lbl{color:#64748b;font-size:.85rem;margin-top:4px;}
    .panel{background:#fff;border-radius:12px;padding:24px;box-shadow:0 4px 18px rgba(13,27,42,.06);margin-bottom:20px;}
    .panel h3{margin:0 0 14px;font-size:1.1rem;}
    table{width:100%;border-collapse:collapse;font-size:.92rem;}
    th,td{text-align:left;padding:10px 8px;border-bottom:1px solid #e2e8f0;}
    th{color:#64748b;font-weight:600;font-size:.8rem;text-transform:uppercase;letter-spacing:.5px;}
    .alert{padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:.9rem;}
    .ok{background:#dcfce7;color:#166534;}
    .err{background:#fee2e2;color:#991b1b;}
    .actions a{display:inline-block;background:#1a4f8a;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none;font-size:.9rem;font-weight:600;margin-right:10px;}
    .actions a.ghost{background:#fff;color:#1a4f8a;border:1.5px solid #1a4f8a;}
    .actions a:hover{opacity:.9;}
  </style>
</head>
<body>
  <header>
    <h1>🎓 Nitte Alumni Network</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="profile.php">Profile</a>
      <a href="logout.php">Log out</a>
    </nav>
  </header>

  <div class="wrap">
    <?php if ($flash_success): ?><div class="alert ok"><?= htmlspecialchars($flash_success) ?></div><?php endif; ?>
    <?php if ($flash_error):   ?><div class="alert err"><?= htmlspecialchars($flash_error) ?></div><?php endif; ?>

    <div class="hero">
      <h2>Welcome back, <?= htmlspecialchars($me['first_name']) ?>!</h2>
      <p>Class of <?= htmlspecialchars($me['graduation_year']) ?> · <?= htmlspecialchars($me['email']) ?></p>
    </div>

    <div class="grid">
      <div class="card"><div class="num"><?= $total_alumni ?></div><div class="lbl">Total alumni registered</div></div>
      <div class="card"><div class="num"><?= $same_year ?></div><div class="lbl">From your batch (<?= htmlspecialchars($me['graduation_year']) ?>)</div></div>
      <div class="card"><div class="num"><?= date('M Y', strtotime($me['created_at'] ?? 'now')) ?></div><div class="lbl">Member since</div></div>
    </div>

    <div class="panel">
      <h3>Recently joined alumni</h3>
      <table>
        <thead><tr><th>Name</th><th>Batch</th><th>Joined</th></tr></thead>
        <tbody>
        <?php while ($r = $recent->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></td>
            <td><?= htmlspecialchars($r['graduation_year']) ?></td>
            <td><?= htmlspecialchars(date('d M Y', strtotime($r['created_at']))) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="panel actions">
      <h3>Quick actions</h3>
      <a href="profile.php">Edit profile</a>
      <a class="ghost" href="index.php#contact">Contact us</a>
    </div>
  </div>
</body>
</html>
