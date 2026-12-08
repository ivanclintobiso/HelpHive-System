<?php
include_once __DIR__ . "/app-settings.php";

require_once __DIR__ . "/../libraries/phpmailer/Exception.php";
require_once __DIR__ . "/../libraries/phpmailer/PHPMailer.php";
require_once __DIR__ . "/../libraries/phpmailer/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


function sendEmail($toEmail, $subject, $body) {
    if (MAIL_USERNAME == "" || MAIL_APP_PASSWORD == "") {
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_APP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = MAIL_PORT;
        $mail->Timeout = 10;
        $mail->CharSet = "UTF-8";

        $mail->setFrom(MAIL_USERNAME, MAIL_FROM_NAME);
        $mail->addAddress($toEmail);

        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();

        return true;
    } catch (Exception $error) {
        error_log("HelpHive email failed: " . $mail->ErrorInfo);

        return false;
    }
}
