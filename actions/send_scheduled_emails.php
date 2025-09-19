<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';

$today = date('Y-m-d');

// Fetch capsules to be sent today
$sql = "SELECT c.id, c.title, c.description, c.user_id, u.email, u.name
        FROM capsules c
        JOIN users u ON c.user_id = u.id
        WHERE c.unlock_date = ? AND c.emailed = 0";

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $today);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $subject = "Your Future Letter Has Arrived!";
    $body = "<h2>Hi {$row['name']},</h2>
            <p>Your time capsule titled <strong>{$row['title']}</strong> has unlocked today.</p>
            <p>{$row['description']}</p>
            <p><a href='http://localhost/tc/public/view_capsule.php?id={$row['id']}'>View Capsule</a></p>
            <p>See you in the future again 🚀</p>";

    if (send_email($row['email'], $row['name'], $subject, $body)) {
        $conn->query("UPDATE capsules SET emailed = 1 WHERE id = {$row['id']}");
    }
}
?>
