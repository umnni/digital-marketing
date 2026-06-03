<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit;
}

// SANITIZE
$name    = htmlspecialchars($_POST['name'] ?? '');
$email   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$mobile  = preg_replace('/[^0-9]/', '', $_POST['number'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

// VALIDATION
if (empty($name) || empty($email) || empty($mobile) || empty($message)) {
    header("Location: index.html?error=empty");
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.html?error=email");
    exit;
}
if (strlen($mobile) !== 10) {
    header("Location: index.html?error=phone");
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
    $mail->Subject = 'New Submission - GET THE BEST OFFER Form';
    $mail->Body = "
        <h3>New GET THE BEST OFFER Submission</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Mobile:</strong> $mobile</p>
        <p><strong>Message:</strong> $message</p>
    ";
    $mail->send();

    // AUTO RESPOND
    $mail->clearAddresses();
    $mail->addAddress($email, $name);
    $mail->Subject = 'Thank You for Requesting the Best Offer!';
    $mail->Body    = "
        Dear $name,<br><br>
        Thank you for showing interest in UMNNI Advertising.<br>
        Our team will contact you shortly.<br><br>
        Regards,<br>UMNNI Advertising
    ";
    $mail->send();

    // REDIRECT BACK
    header("Location: index.html?success=1");
    exit;

} catch (Exception $e) {
    header("Location: index.html?error=mail");
    exit;
}
?>
