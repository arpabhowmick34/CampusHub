<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

function getMailer()
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = MAIL_HOST;
    $mail->SMTPAuth = true;

    $mail->Username = MAIL_USER;
    $mail->Password = MAIL_PASS;

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = MAIL_PORT;

    $mail->setFrom(MAIL_USER, MAIL_FROM_NAME);

    return $mail;
}


// Sends an OTP email. Returns true if it went out, false if it failed.
// We catch the error so a broken internet connection does not crash the page.
function sendOtpMail($email, $subject, $heading, $otp)
{
    try {
        $mail = getMailer();

        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;

        $mail->Body = "
            <h2>CampusHub</h2>
            <p>$heading</p>
            <h1>$otp</h1>
            <p>This code will expire in 5 minutes.</p>
        ";

        $mail->send();

        return true;
    } catch (Exception $e) {
        return false;
    }
}
