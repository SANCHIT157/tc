<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$name     = trim($_POST['name']);
$bio      = trim($_POST['bio']);
$timezone = trim($_POST['timezone']);
$pic_path = null;

// Handle profile picture upload
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    $file_type = $_FILES['profile_pic']['type'];
    
    if (in_array($file_type, $allowed_types)) {
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $filename = 'profile_' . $user_id . '_' . time() . '.' . $ext;
        $destination = __DIR__ . '/../uploads/' . $filename;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
            $pic_path = 'uploads/' . $filename;
        }
    }
}

// Update user info
$query = "UPDATE users SET name = ?, bio = ?, timezone = ?";
if ($pic_path) $query .= ", profile_pic = ?";
$query .= " WHERE id = ?";

if ($pic_path) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssssi', $name, $bio, $timezone, $pic_path, $user_id);
} else {
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $name, $bio, $timezone, $user_id);
}

if ($stmt->execute()) {
    header("Location: dashboard.php?updated=1");
} else {
    echo "Error updating profile.";
}
?>
