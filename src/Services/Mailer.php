<?php

declare(strict_types=1);

namespace App\Services;

use App\Support\Logger;
use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

/**
 * Sends plain-text email over SMTP (PHPMailer). With MAIL_DRIVER=log the message
 * is written to storage/logs/mail.log instead — for local development only.
 */
final class Mailer
{
    public function send(string $to, string $subject, string $body): void
    {
        $config = config('mail');

        if ($config['driver'] === 'log') {
            Logger::write('mail', 'MAIL', "To: $to | Subject: $subject\n$body");

            return;
        }

        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->Port = $config['port'];
        $mail->SMTPAuth = $config['username'] !== '';
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = match ($config['encryption']) {
            'ssl'   => PHPMailer::ENCRYPTION_SMTPS,
            'tls'   => PHPMailer::ENCRYPTION_STARTTLS,
            default => '',
        };
        $mail->setFrom($config['from_address'], $config['from_name']);
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body = $body;

        try {
            $mail->send();
        } catch (\Throwable $e) {
            throw new RuntimeException('Could not send email: ' . $mail->ErrorInfo, 0, $e);
        }
    }
}
