<?php
// view_capsule.php
session_start();
date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
$capsuleId = intval($_GET['id'] ?? 0);
if (!$capsuleId) die('Invalid capsule ID.');

$userId = is_logged_in() ? $_SESSION['user_id'] : 0;

/* ── Fetch capsule first ─────────────────────────────────── */
$sql = "SELECT c.*, u.name AS owner_name, u.email AS owner_email
          FROM capsules c
          JOIN users u ON u.id = c.user_id
         WHERE c.id = ? AND c.deleted_at IS NULL
         LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $capsuleId);
$stmt->execute();
$capsule = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$capsule) die('Capsule not found.');

/* ── Permission logic ────────────────────────────────────── */
$isOwner  = ($capsule['user_id'] == $userId);
$isPublic = $capsule['is_public'] == 1;
$isShared = false;

$visitorEmail = '';
if ($userId) {
    $getEmail = $conn->prepare("SELECT email FROM users WHERE id = ? LIMIT 1");
    $getEmail->bind_param('i', $userId);
    $getEmail->execute();
    $getEmail->bind_result($visitorEmail);
    $getEmail->fetch();
    $getEmail->close();
}

if (!$isOwner && !$isPublic) {
    if ($visitorEmail) {
        $rs = $conn->prepare(
          "SELECT 1 FROM recipients
           WHERE capsule_id = ? AND email = ?
           LIMIT 1"
        );
        $rs->bind_param('is', $capsuleId, $visitorEmail);
        $rs->execute();
        $rs->store_result();
        $isShared = $rs->num_rows > 0;
        $rs->close();
    }

    if (!$isShared) {
        die('You do not have permission to view this capsule.');
    }
}

/* ── 3. Determine lock status ────────────────────────────── */
$now        = time();
$unlockTime = strtotime($capsule['unlock_date']);
$isLocked   = ($capsule['status'] === 'locked') && ($unlockTime > $now);

// Auto-update capsule if unlock time has passed
if ($capsule['status'] === 'locked' && $unlockTime <= $now) {
    $conn->query("UPDATE capsules SET status = 'opened', opened_at = NOW() WHERE id = $capsuleId");
    $capsule['status'] = 'opened';
    $isLocked = false;

    // Send mail now (only once)
    require_once __DIR__ . '/../includes/mailer.php';

    $body = "<h2>📬 {$capsule['title']} is unlocked!</h2>
      <p>{$capsule['description']}</p>
      <p><a href='http://localhost/tc/public/view_capsule.php?id={$capsuleId}'>📂 View Capsule</a></p>";

    send_email($capsule['owner_email'], $capsule['owner_name'], "Your capsule \"{$capsule['title']}\" unlocked!", $body);

    $rec = $conn->query("SELECT email FROM recipients WHERE capsule_id = {$capsuleId}");
    while ($row = $rec->fetch_assoc()) {
        send_email($row['email'], '', "A capsule shared with you just unlocked!", $body);
        usleep(300000);
    }
}

/* ── 4. Fetch media files ────────────────────────────────── */
$media = [];
$mres  = $conn->query("SELECT media_type,file_path FROM capsule_media WHERE capsule_id = $capsuleId AND deleted_at IS NULL");
while ($row = $mres->fetch_assoc()) $media[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($capsule['title']) ?> | Future Letters</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:"Segoe UI",Arial,sans-serif;background:#f4f7ff;padding:20px;color:#222}
.container{max-width:800px;margin:auto;background:#fff;border-radius:12px;padding:30px;box-shadow:0 2px 12px rgba(0,0,0,.08)}
h1{margin-top:0;color:#667eea}
.meta{font-size:.9rem;color:#555;margin-bottom:15px}
.countdown{color:#e53e3e;font-weight:bold;font-size:1.1rem}
.media-grid{display:grid;gap:16px;margin-top:20px}
.media-grid img,.media-grid video,.media-grid audio{width:100%;border-radius:8px}
button.back{background:#667eea;color:#fff;border:none;padding:8px 16px;border-radius:25px;cursor:pointer;margin-bottom:20px}
button.back:hover{background:#5a67d8}
</style>
<style>
.lightbox-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.9);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}
.lightbox-overlay img {
  max-width: 90%;
  max-height: 90%;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(255,255,255,0.3);
}
.lightbox-overlay.active {
  display: flex;
}
</style>
</head>
<body>
<button class="back" onclick="history.back()">← Back</button>
<div class="container">
  <h1><?= htmlspecialchars($capsule['title']) ?></h1>
  <p class="meta">
    By <strong><?= htmlspecialchars($capsule['owner_name']) ?></strong> |
    Unlock date: <?= date('F j, Y H:i', $unlockTime) ?> |
    Status: <strong><?= $isLocked ? 'Locked 🔒' : 'Opened 🔓' ?></strong>
  </p>
  <?php if ($isLocked): ?>
    <?php $remaining = $unlockTime - $now; ?>
    <p class="countdown" data-remaining="<?= $remaining ?>"></p>
    <p>This capsule is still locked. Come back when the countdown reaches 0.</p>
  <?php else: ?>
    <p><?= nl2br(htmlspecialchars($capsule['description'])) ?></p>
    <?php if ($media): ?>
      <div class="media-grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
        <?php foreach($media as $m): ?>
          <?php if($m['media_type']==='image'): ?>
            <a href="../<?= htmlspecialchars($m['file_path']) ?>" class="lightbox">
              <img src="../<?= htmlspecialchars($m['file_path']) ?>" alt="">
            </a>
          <?php elseif($m['media_type']==='video'): ?>
            <video controls src="../<?= htmlspecialchars($m['file_path']) ?>"></video>
          <?php elseif($m['media_type']==='audio'): ?>
            <audio controls src="../<?= htmlspecialchars($m['file_path']) ?>"></audio>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php if ($isLocked): ?>
<script>
function fmt(t){const d=Math.floor(t/86400),h=Math.floor((t%86400)/3600),m=Math.floor((t%3600)/60),s=t%60;return`${d}d ${h}h ${m}m ${s}s`;}
const cd = document.querySelector('.countdown');
let sec = parseInt(cd.dataset.remaining,10);
cd.textContent = fmt(sec);
const iv = setInterval(()=>{
  sec--;
  if(sec <= 0){
    clearInterval(iv);
    location.reload(); // reload page to update status and content
  } else {
    cd.textContent = fmt(sec);
  }
},1000);
</script>
<?php endif; ?>
<div class="lightbox-overlay" id="lightbox">
  <img src="" id="lightbox-img" alt="Preview">
</div>
<script>
document.querySelectorAll('a.lightbox').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const lightbox = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    img.src = link.href;
    lightbox.classList.add('active');
  });
});
document.getElementById('lightbox').addEventListener('click', () => {
  document.getElementById('lightbox').classList.remove('active');
});
</script>
</body>
</html>
