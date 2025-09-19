<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$token = $_GET['token'] ?? '';

if ($token === '') {
    header('Location: login.php?verify=invalid');
    exit;
}

// Check if token is valid and user is not already verified
$stmt = $conn->prepare("SELECT id FROM users WHERE verify_token = ? AND email_verified = 0 LIMIT 1");
$stmt->bind_param('s', $token);
$stmt->execute();
$stmt->bind_result($uid);

if ($stmt->fetch()) {
    $stmt->close();

    // Update user to mark as verified
    $conn->query("UPDATE users SET email_verified = 1, verify_token = NULL WHERE id = $uid");

    // Optionally log the user in automatically
    $_SESSION['user_id'] = $uid;
    
    header('Location: dashboard.php?verified=1');
    exit;
} else {
    $stmt->close();
    header('Location: login.php?verify=invalid');
    exit;
}
?>
