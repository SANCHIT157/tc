<?php
// /tc/actions/create_capsule_process.php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

// Force timezone
date_default_timezone_set('Asia/Kolkata');

$userId      = $_SESSION['user_id'];
$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$unlockInput = $_POST['unlock_date'] ?? '';
$isPublic    = isset($_POST['is_public']) ? 1 : 0;

/* ── Validation ─────────────────────────────── */
if ($title === '' || $unlockInput === '') {
    $_SESSION['error'] = 'Title and unlock date are required.';
    header('Location: ../public/create_capsule.php');
    exit;
}

/* ── Date Parsing ───────────────────────────── */
try {
    $unlockDate = (new DateTime($unlockInput))->format('Y-m-d H:i:s');
} catch (Exception $e) {
    $_SESSION['error'] = 'Invalid unlock date format.';
    header('Location: ../public/create_capsule.php');
    exit;
}

/* ── Insert capsule ─────────────────────────── */
$stmt = $conn->prepare(
  "INSERT INTO capsules
   (user_id, title, description, unlock_date, is_public)
   VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param('isssi', $userId, $title, $description, $unlockDate, $isPublic);

if (!$stmt->execute()) {
    $_SESSION['error'] = 'Could not create capsule. Please try again.';
    header('Location: ../public/create_capsule.php');
    exit;
}
$capsuleId = $stmt->insert_id;
$stmt->close();

/* ── Handle media uploads ───────────────────── */
$uploadDir = __DIR__ . '/../uploads/';
$allowed   = ['image', 'video', 'audio'];

if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if (!empty($_FILES['media_files']['name'][0])) {
    foreach ($_FILES['media_files']['error'] as $i => $err) {
        if ($err !== UPLOAD_ERR_OK) continue;

        $tmp   = $_FILES['media_files']['tmp_name'][$i];
        $orig  = basename($_FILES['media_files']['name'][$i]);
        $mime  = mime_content_type($tmp);
        $type  = explode('/', $mime)[0];

        if (!in_array($type, $allowed)) continue;

        $ext     = pathinfo($orig, PATHINFO_EXTENSION);
        $newName = uniqid('cap_') . '.' . $ext;
        $dest    = $uploadDir . $newName;

        if (move_uploaded_file($tmp, $dest)) {
            $relPath = 'uploads/' . $newName;
            $media = $conn->prepare(
              "INSERT INTO capsule_media (capsule_id, media_type, file_path)
               VALUES (?, ?, ?)"
            );
            $media->bind_param('iss', $capsuleId, $type, $relPath);
            $media->execute();
            $media->close();
        }
    }
}

/* ── Handle recipients ──────────────────────── */
$emailsRaw = trim($_POST['recipients'] ?? '');
if ($emailsRaw !== '') {
    $emails = array_filter(array_map('trim', explode(',', $emailsRaw)));
    $recStmt = $conn->prepare(
        "INSERT INTO recipients (capsule_id, email) VALUES (?, ?)"
    );
    foreach ($emails as $mail) {
        if (filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            $recStmt->bind_param('is', $capsuleId, $mail);
            $recStmt->execute();
        }
    }
    $recStmt->close();
}

/* ── Redirect on success ────────────────────── */
$_SESSION['success'] = 'Capsule created successfully!';
header('Location: ../public/dashboard.php');
exit;
