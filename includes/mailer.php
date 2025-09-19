<?php
/**
 * Universal e‑mail helper for Future Letters
 *
 * Usage:
 *   require_once __DIR__.'/mailer.php';
 *   send_email('to@example.com','Name','Subject','<h1>HTML</h1>');
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function send_email(string $to, string $name, string $subject, string $html, string $alt = ''): bool
{
    $mail = new PHPMailer(true);
    try {
        /* ── SMTP SETTINGS (edit!) ─────────────────────────── */
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';        // change to your SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sanchitrout1312@gmail.com';        // change
        $mail->Password   = 'weyc vnxi qfed zzmt';          // change
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        /* ── RECIPIENT & CONTENT ───────────────────────────── */
        $mail->setFrom('no-reply@futureletters.com', 'Future Letters');
        $mail->addAddress($to, $name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = $alt ?: strip_tags($html);

        $mail->send();
        $mail->clearAddresses();      // important when you reuse $mail
        $mail->clearAttachments();
       
        return true;

    } catch (Exception $e) {
        error_log('Mailer error: '.$mail->ErrorInfo);
        return false;
    }
}
?>