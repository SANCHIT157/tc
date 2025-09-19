<?php
require_once __DIR__ . '/../includes/db.php';

$query = "SELECT c.id, c.title, c.description, c.unlock_date, u.name AS author
          FROM capsules c
          JOIN users u ON c.user_id = u.id
          WHERE c.is_public = 1 AND c.status = 'opened'
          ORDER BY c.unlock_date DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Explore Capsules ✉</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 0; }
    .header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 20px 40px; text-align: center; }
    .header h1 { margin: 0; font-size: 32px; }
    .container { padding: 30px 40px; }
    .capsule-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .capsule-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); transition: transform 0.2s ease; }
    .capsule-card:hover { transform: scale(1.02); }
    .capsule-title { font-size: 20px; font-weight: bold; margin-bottom: 10px; color: #333; }
    .capsule-author { font-size: 14px; color: #666; margin-bottom: 8px; }
    .capsule-date { font-size: 13px; color: #999; margin-bottom: 12px; }
    .capsule-message { font-size: 15px; color: #444; line-height: 1.5; max-height: 120px; overflow: hidden; text-overflow: ellipsis; }
  </style>
</head>
<body>

<div class="header">
  <h1>📬 Explore Time Capsules</h1>
  <p>Discover letters to the future written by others</p>
</div>

<div class="container">
  <div class="capsule-grid">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="capsule-card">
          <div class="capsule-title"><?= htmlspecialchars($row['title']) ?></div>
          <div class="capsule-author">By <?= htmlspecialchars($row['author']) ?></div>
          <div class="capsule-date">Unlocked on: <?= date('F j, Y', strtotime($row['unlock_date'])) ?></div>
          <div class="capsule-message"><?= nl2br(htmlspecialchars(mb_strimwidth($row['description'], 0, 180, '…'))) ?></div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No public capsules available yet.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
