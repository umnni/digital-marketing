<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: contact-us.html");
    exit;
}

// SANITIZE
$name    = htmlspecialchars($_POST['name'] ?? '');
$email   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$mobile  = preg_replace('/[^0-9]/', '', $_POST['number'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

// VALIDATION
if (empty($name) || empty($email) || empty($mobile) || empty($message)) {
    header("Location: contact-us.html?error=empty");
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact-us.html?error=email");
    exit;
}
if (strlen($mobile) !== 10) {
    header("Location: contact-us.html?error=phone");
    exit;
}

$mail = new PHPMailer(true);

try {
    // SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'vaividhyasakshi@gmail.com';
    $mail->Password   = 'xoyxakekdnjkogms';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    // SEND TO ADMIN
    $mail->setFrom('vaividhyasakshi@gmail.com', 'Umnni.com');
    $mail->addAddress('vaividhyasakshi@gmail.com');
    $mail->isHTML(true);
    $mail->Subject = 'New Submission - SEND US A MAIL Form';
    $mail->Body = "
        <h3>New SEND US A MAIL Form Submission</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Mobile:</strong> $mobile</p>
        <p><strong>Message:</strong> $message</p>
    ";
    $mail->send();

    // AUTO-REPLY
    $mail->clearAddresses();
    $mail->addAddress($email, $name);
    $mail->Subject = 'Thank You for Contacting Us';
    $mail->Body    = "
        Dear $name,<br><br>
        Thank you for contacting UMNNI Advertising.<br>
        We have received your message and will get back to you shortly.<br><br>
        Regards,<br>UMNNI Advertising
    ";
    $mail->send();

    // REDIRECT BACK
    header("Location: contact-us.html?success=1");
    exit;

} catch (Exception $e) {
    header("Location: contact-us.html?error=mail");
    exit;
}
?>
