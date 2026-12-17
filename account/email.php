<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
//
// YOU NEED LARAGON MAILPIT RUNNING
// To see your emails go to:
// http://localhost:8025/
//
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 
require __DIR__ . '/../../PHPMailer/src/Exception.php';
require __DIR__ . '/../../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../../PHPMailer/src/SMTP.php';
 
$mail = new PHPMailer(true);
 
try {
    // Server settings for Mailpit
    $mail->isSMTP();
    $mail->Host       = '127.0.0.1';
    $mail->Port       = 1025;
    $mail->SMTPAuth   = false;
    $mail->SMTPSecure = false;
 
    // Optional: Enable verbose debug output during testing
    $mail->Timeout   = 10;
    // $mail->SMTPDebug = \PHPMailer\PHPMailer\SMTP::DEBUG_SERVER;
 
    // Recipients (any test address works with Mailpit)
    $mail->setFrom('noreply@example.test', 'The Pet Lads');
    $mail->addAddress($_SESSION['user_email'], 'Valued Customer');
 
    // Content
    $link = 'http://localhost/GitHub/pets/account/verify.php?token='. urlencode(htmlspecialchars($_SESSION['user_token']));
    $mail->isHTML(true);
    $mail->Subject = 'Please verify your account';
    $mail->Body    = '
        <p>Please click the following link to verify your account.</p>
        <a href="' . htmlspecialchars($link) . '">Click to verify account</a>';
    // $mail->AltBody = 'This is a test email sent via PHPMailer to Mailpit.';
 
    $mail->send();
    echo 'Verification email sent! Please check Mailpit.<br>';
} catch (Exception $e) {
    echo 'Message could not be sent. Mailer Error: {$mail->ErrorInfo}<br><a href="login_homepage.php">Return to home</a>';
}