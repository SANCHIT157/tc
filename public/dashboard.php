<script>
  setTimeout(() => {
    const msg = document.querySelector("div[style*='background:#d4edda']");
    if(msg) msg.style.display = "none";
  }, 4000);
</script>

<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

// Force server timezone to Asia/Kolkata
date_default_timezone_set('Asia/Kolkata');

$userId = $_SESSION['user_id'];

// ── fetch user
$stmt = $conn->prepare("SELECT name,email,bio,timezone,profile_pic FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($name,$email,$bio,$timezone,$profile_pic);
$stmt->fetch();
$stmt->close();

// ── fetch capsules
$capsules = [];
$statLocked = $statOpened = 0;
$stmt = $conn->prepare(
  "SELECT id,title,description,status,unlock_date
     FROM capsules
    WHERE user_id = ? AND deleted_at IS NULL
 ORDER BY created_at DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
  ($row['status'] === 'locked' ? $statLocked++ : $statOpened++);

  $unlockDate = new DateTime($row['unlock_date'], new DateTimeZone('Asia/Kolkata'));
  $row['unlock_display'] = $unlockDate->format('Y-m-d H:i:s');
  $row['remaining_seconds'] = max(0, $unlockDate->getTimestamp() - time());

  $capsules[] = $row;
}
$stmt->close();
$totalCaps = $statLocked + $statOpened;

// Avatar path fallback
$avatar = ($profile_pic && file_exists(__DIR__ . '/../' . $profile_pic))
          ? '../' . ltrim($profile_pic, '/')
          : '../uploads/default-avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Future Letters</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* ✦ RESET & GLOBAL */
*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:"Segoe UI",Arial,sans-serif;
  background:#f4f4f4;
  color:#222;
  transition:background .3s,color .3s;
}

/* ✦ HEADER */
header{
  background:#667eea;
  color:#fff;
  padding:16px 24px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
header nav a{
  color:#fff;
  text-decoration:none;
  margin-left:14px;
  font-weight:600;
  transition:opacity .2s;
}
header nav a:hover{opacity:.85}
.toggle-btn{
  font-size:20px;
  background:none;
  border:none;
  color:#fff;
  cursor:pointer;
}

/* ✦ LAYOUT */
.container{
  display:flex;
  gap:24px;
  padding:24px;
  max-width:1300px;
  margin:auto;
}
@media(max-width:900px){
  .container{flex-direction:column}
}

/* ✦ SIDEBAR */
.sidebar{
  flex:0 0 260px;
  background:#fff;
  border-radius:12px;
  padding:24px;
  box-shadow:0 2px 8px rgba(0,0,0,.08);
  text-align:center;
}
.sidebar h2{font-size:22px;margin:12px 0}
.sidebar p{font-size:14px;color:#666;margin:6px 0}

/* ✦ MAIN */
.main{flex:1}

/* ✦ STATS CARDS */
.stats{
  display:flex;
  gap:18px;
  margin-bottom:24px;
}
.stat-card{
  flex:1;
  background:#fff;
  border-radius:12px;
  padding:20px;
  text-align:center;
  box-shadow:0 2px 8px rgba(0,0,0,.08);
}
.stat-card h3{
  margin:0 0 4px;
  font-size:28px;
  color:#667eea;
}
.stat-card span{font-size:12px;color:#666}

/* ✦ CAPSULE LIST */
.capsule{
  background:#fff;
  border-radius:12px;
  padding:18px;
  margin-bottom:18px;
  box-shadow:0 2px 6px rgba(0,0,0,.06);
}
.capsule h4{margin:0 0 6px;font-size:18px}
.capsule p{font-size:14px;color:#555;margin-bottom:6px}
.capsule span{font-size:12px;color:#777}
.btn{
  display:inline-block;
  padding:8px 18px;
  background:#667eea;
  color:#fff;
  border-radius:25px;
  font-size:13px;
  text-decoration:none;
  margin-top:10px;
}
.btn:hover{background:#5a67d8}

/* ✦ DARK MODE */
body.dark-mode{
  background:#1e1e1e;
  color:#ddd;
}
body.dark-mode header{background:#2d3748}
body.dark-mode .sidebar,
body.dark-mode .stat-card,
body.dark-mode .capsule{background:#2c2c2c;color:#ddd}
body.dark-mode .stat-card h3{color:#90cdf4}
body.dark-mode .btn{background:#90cdf4;color:#000}
</style>

</head>
<body>

<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
  <div id="success-msg" style="background:#d4edda;color:#155724;padding:12px 20px;margin:20px;border:1px solid #c3e6cb;border-radius:6px;text-align:center;">
    ✅ Your capsule has been saved successfully!
  </div>
  <script>
    // Auto-hide after 4s and remove URL param
    setTimeout(() => {
      const msg = document.getElementById("success-msg");
      if (msg) msg.style.display = "none";

      if (history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete('success');
        history.replaceState(null, '', url);
      }
    }, 4000);
  </script>
<?php endif; ?>


<header style="display:flex;justify-content:space-between;align-items:center;background:#667eea;color:#fff;padding:16px 24px">
  <div style="font-size:1.2rem;font-weight:bold">Future Letters ✉ - Dashboard</div>
  <div style="display:flex;align-items:center;gap:16px">
    <button onclick="toggleDarkMode()" style="font-size:18px;background:none;border:none;color:#fff;cursor:pointer">🌓</button>
    <nav style="display:flex;gap:12px">
      <a href="create_capsule.php">+ New Capsule</a>
      <a href="explore.php" target="_blank">🌍 Explore</a>
      <a href="explore_user.php">👥 My Network</a>
      <a href="../logout.php">Logout</a>
    </nav>
    <img src="<?= $avatar ?>" alt="Profile" style="width:40px;height:40px;border-radius:50%;object-fit:cover">
  </div>
</header>
<?php if (isset($_SESSION['error'])): ?>
  <div style="background:#fdecea;color:#b71c1c;padding:12px;margin:12px 0;border-radius:6px">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
  </div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
  <div style="background:#e6ffed;color:#1a7f37;padding:12px;margin:12px 0;border-radius:6px">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
  </div>
<?php endif; ?>



<div class="container">
  <div class="sidebar">
    <img src="<?= $avatar ?>" alt="Profile" style="width:110px;height:110px;border-radius:50%;object-fit:cover;margin-bottom:15px">
    <h2><?= htmlspecialchars($name) ?></h2>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <?php if ($bio): ?>
      <p><?= nl2br(htmlspecialchars($bio)) ?></p>
    <?php endif; ?>
    <a class="btn" href="edit_profile.php">Edit profile</a>
  </div>

  <div class="main">
    <div class="stats">
      <div class="stat-card"><h3><?= $totalCaps ?></h3><span>Total Capsules</span></div>
      <div class="stat-card"><h3><?= $statLocked ?></h3><span>Locked</span></div>
      <div class="stat-card"><h3><?= $statOpened ?></h3><span>Opened</span></div>
    </div>

    <h3>Your Capsules</h3>
    <?php if (!$capsules): ?>
      <p>You haven't created any capsules yet.</p>
    <?php else: foreach ($capsules as $cap): ?>
      <div class="capsule" <?= $cap['status'] === 'locked' ? "data-remaining='{$cap['remaining_seconds']}'" : '' ?>>
        <h4><?= htmlspecialchars($cap['title']) ?></h4>
        <p><?= htmlspecialchars($cap['description']) ?></p>
        <span>Status: <strong><?= ucfirst($cap['status']) ?></strong> · Unlocks: <?= $cap['unlock_display'] ?> </span><br>
        <?php if ($cap['status'] === 'locked'): ?>
          <span class="countdown"></span><br>
        <?php endif; ?>
        <a class="btn" href="view_capsule.php?id=<?= $cap['id'] ?>">Open</a>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<script>
function toggleDarkMode(){
  document.body.classList.toggle("dark-mode");
  localStorage.setItem("dark", document.body.classList.contains("dark-mode"));
}
if(localStorage.getItem("dark") === "true"){
  document.body.classList.add("dark-mode");
}

function formatTime(sec){
  const d = Math.floor(sec / 86400);
  const h = Math.floor((sec % 86400) / 3600);
  const m = Math.floor((sec % 3600) / 60);
  const s = sec % 60;
  return `${d}d ${h}h ${m}m ${s}s`;
}

document.querySelectorAll('.capsule[data-remaining]').forEach(capsule => {
  let sec = parseInt(capsule.dataset.remaining);
  const countdown = capsule.querySelector('.countdown');
  countdown.textContent = formatTime(sec);
  const timer = setInterval(() => {
    sec--;
    if(sec <= 0){
      countdown.textContent = '🔓 unlocking…';
      clearInterval(timer);
    } else {
      countdown.textContent = formatTime(sec);
    }
  }, 1000);
});
</script>
</body>
</html>
