<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /public/login.php?error=unauthorized');
        exit;
    }
}

function login_user(int $userId, string $name): void
{
    session_regenerate_id(true);          // prevent fixation
    $_SESSION['user_id'] = $userId;
    $_SESSION['name']    = $name;
}

function logout_user(): void
{
    session_unset();
    session_destroy();
}
?>