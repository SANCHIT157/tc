<?php
// trigger_cron.php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Unauthorized');
}

ob_start();
include __DIR__ . '/../actions/unlock_cron.php';
$output = ob_get_clean();
echo $output;
?>