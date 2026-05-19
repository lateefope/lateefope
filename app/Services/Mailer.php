<?php
declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public function send(string $to, string $subject, string $html): bool
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = (string) env('SMTP_HOST');
        $mail->Port = (int) env('SMTP_PORT', 587);
        $mail->SMTPAuth = true;
        $mail->Username = (string) env('SMTP_USERNAME');
        $mail->Password = (string) env('SMTP_PASSWORD');
        $mail->SMTPSecure = (string) env('SMTP_ENCRYPTION', 'tls');
        $mail->setFrom((string) env('MAIL_FROM_ADDRESS'), (string) env('MAIL_FROM_NAME', 'PrimeWear'));
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $html;
        return $mail->send();
    }
}
