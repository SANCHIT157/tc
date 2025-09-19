<?php
require_once __DIR__ . '/includes/auth.php';

logout_user();                       // clear session
header('Location: index.php'); // back to the home (index) page
exit;
?>
