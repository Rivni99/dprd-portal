<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '../../vendor/autoload.php'; // Composer autoload

function sendEmailGmail($to, $subject, $body, $attachments = []) {
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'minahasadprd@gmail.com'; // ganti email Gmail
        $mail->Password   = 'sagc wnev jiet czzn';  // gunakan App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Charset UTF-8 untuk emoji dan karakter non-ASCII
        $mail->CharSet = 'UTF-8';

        //Recipients
        $mail->setFrom('minahasadprd@gmail.com', 'Website Aspirasi');

        if (is_array($to)) {
            foreach ($to as $email) {
                $mail->addAddress($email);
            }
        } else {
            $mail->addAddress($to);
        }

        // Attachments
        if (!empty($attachments)) {
            foreach ($attachments as $filePath) {
                if (file_exists($filePath)) {
                    $mail->addAttachment($filePath);
                }
            }
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Mailer Error: {$mail->ErrorInfo}";
    }
}
