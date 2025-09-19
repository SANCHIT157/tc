<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$uid = $_SESSION['user_id'];

$query = "
 (SELECT c.id, c.title, c.description, c.unlock_date, u.name AS author
    FROM capsules c
    JOIN users u ON u.id = c.user_id
   WHERE c.is_public=1 AND c.status='opened' AND c.deleted_at IS NULL)

 UNION DISTINCT
 (SELECT c.id, c.title, c.description, c.unlock_date, u.name
    FROM capsules c
    JOIN users u ON u.id = c.user_id
   WHERE c.user_id = ?)

 UNION DISTINCT
 (SELECT c.id, c.title, c.description, c.unlock_date, u.name
    FROM recipients r
    JOIN capsules c ON c.id = r.capsule_id
    JOIN users u ON u.id = c.user_id
   WHERE r.email = (SELECT email FROM users WHERE id=?)
     AND c.status='opened' AND c.deleted_at IS NULL)

 ORDER BY unlock_date DESC
 LIMIT 100
";

$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $uid, $uid);
$stmt->execute();
$capsules = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Network – Explore | Future Letters</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family:'Segoe UI',sans-serif; background:#f0f4f8; margin:0; }
    header { background:#667eea; color:#fff; padding:18px; text-align:center; position:relative; }
    header a { color:#fff; text-decoration:none; font-weight:600; position:absolute; left:20px; top:20px; }
    .container { max-width:1100px; margin:30px auto; padding:0 20px; }
    .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:22px; }
    .card { background:#fff; border-radius:14px; padding:18px; box-shadow:0 4px 12px rgba(0,0,0,.08); transition:.2s; }
    .card:hover { transform:translateY(-4px); }
    .card h3 { margin:0 0 8px; font-size:19px; color:#667eea; }
    .card p { font-size:14px; color:#555; height:90px; overflow:hidden; }
    .card small { font-size:.8rem; color:#777; }
  </style>
</head>
<body>

<header>
  <a href="dashboard.php">← Dashboard</a>
  My Network Capsules ✨
</header>

<div class="container">
  <?php if (!$capsules): ?>
    <p>No capsules found in your network yet.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($capsules as $cap): ?>
        <div class="card">
          <h3><?= htmlspecialchars($cap['title']) ?></h3>
          <p><?= nl2br(htmlspecialchars(mb_strimwidth($cap['description'], 0, 160, '…'))) ?></p>
          <small>Unlocked: <?= date('M j, Y', strtotime($cap['unlock_date'])) ?> · by <?= htmlspecialchars($cap['author']) ?></small>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
