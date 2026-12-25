<?php
/**
 * Optional Email Helper (PHPMailer)
 *
 * Reads SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD, SMTP_ENCRYPTION,
 * SMTP_FROM_NAME from config/config.php (which reads config/production.php or env vars).
 * Safely returns false when SMTP credentials are not configured.
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/Exception.php';

function sendMail(string $to, string $subject, string $body): bool
{
    if (
        !defined('SMTP_USERNAME') || !defined('SMTP_PASSWORD') ||
        SMTP_USERNAME === '' || SMTP_PASSWORD === '' ||
        !filter_var($to, FILTER_VALIDATE_EMAIL)
    ) {
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host     = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->Port     = SMTP_PORT;

        if (SMTP_ENCRYPTION === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        return $mail->send();
    } catch (Exception $e) {
        error_log('HMS Mail error: ' . $mail->ErrorInfo);
        return false;
    }
}
