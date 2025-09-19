<?php
// actions/register_process.php
session_start();
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Invalid request method.';
    header('Location: /tc/public/register.php');
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    $_SESSION['error'] = 'Please fill in all the fields.';
    header('Location: /tc/public/register.php');
    exit;
}

/* Check for existing email */
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $_SESSION['error'] = 'An account with this email already exists.';
    header('Location: /tc/public/register.php');
    exit;
}
$stmt->close();

/* Insert new user */
$hash        = password_hash($password, PASSWORD_DEFAULT);
$verifyToken = bin2hex(random_bytes(32));

$ins = $conn->prepare("
  INSERT INTO users (name, email, password, verify_token, email_verified)
  VALUES (?, ?, ?, ?, 0)
");
$ins->bind_param('ssss', $name, $email, $hash, $verifyToken);

if ($ins->execute()) {
    // Send verification email
    require_once __DIR__ . '/../includes/mailer.php';

    $verifyLink = "http://localhost/tc/public/verify.php?token=$verifyToken";

    // Show quick message while email is sent
    echo "<!DOCTYPE html>
    <html><head><meta http-equiv='refresh' content='0;url=../public/login.php?verify_sent=1'></head>
    <body><p style='font-family:sans-serif;padding:2rem;text-align:center;'>Creating your account... Please wait ⏳</p></body></html>";
    flush();
    ob_flush();

    send_email(
        $email,
        $name,
        'Verify your e-mail for Future Letters',
        "<h2>Hello $name!</h2>
         <p>Thanks for joining <strong>Future Letters</strong>.</p>
         <p>Please verify your e-mail by clicking below:</p>
         <p><a href=\"$verifyLink\" style=\"
                display:inline-block;padding:12px 24px;
                background:#667eea;color:#fff;border-radius:30px;
                text-decoration:none;\">Verify my e-mail</a></p>
         <p>See you in the future! 🚀</p>"
    );

    exit;

} else {
    $_SESSION['error'] = 'Something went wrong during registration. Please try again.';
    header('Location: /tc/public/register.php');
    exit;
}
