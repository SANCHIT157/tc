<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = $_SESSION['user_id'];

$name     = trim($_POST['name'] ?? '');
$bio      = trim($_POST['bio'] ?? '');
$timezone = trim($_POST['timezone'] ?? '');

if ($name === '') {
    header('Location: edit_profile.php?error=empty');
    exit;
}

$stmt = $conn->prepare("UPDATE users SET name = ?, bio = ?, timezone = ? WHERE id = ?");
$stmt->bind_param('sssi', $name, $bio, $timezone, $userId);

if ($stmt->execute()) {
    $_SESSION['user_name'] = $name; // update session name if used
    header('Location: dashboard.php?updated=1');
} else {
    header('Location: edit_profile.php?error=failed');
}
?>
