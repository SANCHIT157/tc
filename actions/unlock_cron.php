<?php
// unlock_cron.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';

date_default_timezone_set('Asia/Kolkata');

$now = date('Y-m-d H:i:s');

echo "[CRON] Unlock check started at $now\n";

/* ── 1. Fetch capsules due for unlock ─────────────── */
$sql = "SELECT c.id, c.title, c.description,
               u.email AS owner_email, u.name AS owner_name
          FROM capsules c
          JOIN users u ON u.id = c.user_id
         WHERE c.status = 'locked'
           AND c.unlock_date <= ?
           AND c.deleted_at IS NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $now);
$stmt->execute();
$caps = $stmt->get_result();

$owners = $recips = $capsulesUnlocked = 0;

while ($cap = $caps->fetch_assoc()) {
    $capsulesUnlocked++;

    /* ── 2. Mark capsule as opened ───────────── */
    $conn->query("UPDATE capsules SET status='opened', opened_at=NOW() WHERE id={$cap['id']}");

    /* ── 3. Prepare email content ───────────── */
    $body = "
      <h2>📬 {$cap['title']} is unlocked!</h2>
      <p>{$cap['description']}</p>
      <p><a href='http://localhost/tc/public/view_capsule.php?id={$cap['id']}'>📂 View Capsule</a></p>";

    /* ── 4. Send to owner ───────────── */
    echo "Sending to owner: {$cap['owner_email']}... ";
    if (send_email($cap['owner_email'], $cap['owner_name'], "Your capsule \"{$cap['title']}\" unlocked!", $body)) {
        echo "✓ Sent\n";
        $owners++;
    } else {
        echo "✗ Failed\n";
    }

    /* ── 5. Send to each recipient ─────── */
    $rec = $conn->query("SELECT email FROM recipients WHERE capsule_id = {$cap['id']}");
    while ($row = $rec->fetch_assoc()) {
        $to = $row['email'];
        echo "Sending to recipient: {$to}... ";
        if (send_email($to, '', "A capsule shared with you just unlocked!", $body)) {
            echo "✓ Sent\n";
            $recips++;
        } else {
            echo "✗ Failed\n";
        }

        // Optional: rate-limit for Gmail
        usleep(500000);  // 0.5 sec delay
    }
}

echo "✅ Done: Capsules unlocked: {$capsulesUnlocked}, Owner mails: {$owners}, Recipient mails: {$recips}\n";
?>