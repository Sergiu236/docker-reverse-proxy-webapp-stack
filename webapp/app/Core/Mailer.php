<?php
declare(strict_types=1);

namespace App\Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function send(string $to, string $subject, string $body): void
    {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $_ENV['MAIL_HOST']     ?? 'mailhog';
            $mail->Port       = (int)($_ENV['MAIL_PORT'] ?? 1025);
            $mail->SMTPAuth   = false;
            $mail->From       = $_ENV['MAIL_FROM']     ?? 'noreply@webapp.local';
            $mail->FromName   = $_ENV['MAIL_FROM_NAME'] ?? 'WebApp';

            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
        } catch (Exception $e) {
            error_log('Mailer error: ' . $mail->ErrorInfo);
        }
    }
}
