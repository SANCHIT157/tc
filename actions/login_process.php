<?php
// actions/login_process.php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

/* 1. Allow only POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /tc/public/login.php');
    exit;
}

/* 2. Collect & validate input */
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['error'] = 'Please enter both email and password.';
    header('Location: /tc/public/login.php');
    exit;
}

/* 3. Fetch user */
$stmt = $conn->prepare(
  "SELECT id, name, password, email_verified
     FROM users
    WHERE email = ?
      AND deleted_at IS NULL
    LIMIT 1"
);
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($id, $name, $hash, $email_verified);

if ($stmt->fetch()) {
    if (!password_verify($password, $hash)) {
        $_SESSION['error'] = 'Incorrect password.';
        header('Location: /tc/public/login.php');
        exit;
    }

    if (!$email_verified) {
        $_SESSION['error'] = 'Please verify your email before logging in.';
        header('Location: /tc/public/login.php');
        exit;
    }

    // ✅ Login successful
    session_regenerate_id(true);
    login_user($id, $name);
    header('Location: ../public/dashboard.php');
    exit;
}

// ✘ No such user
$_SESSION['error'] = 'No account found with that email.';
header('Location: /tc/public/login.php');
exit;
