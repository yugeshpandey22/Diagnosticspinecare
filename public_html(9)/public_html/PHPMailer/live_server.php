<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if(isset($_POST['send'])) {
    $userEmail = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $userSubject = htmlspecialchars($_POST['subject']);
    $userMessage = htmlspecialchars($_POST['message']);
    $adminEmail = "contact@yourdomain.com"; 

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'contact@yourdomain.com'; 
        $mail->Password = 'your-email-password'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587; 

        $mail->setFrom('contact@yourdomain.com', 'Your Website');
        $mail->addAddress($adminEmail);
        $mail->addReplyTo($userEmail);
        $mail->Subject = "Enquiry: " . $userSubject;
        $mail->Body    = "You have received a new enquiry from: $userEmail\n\nMessage:\n$userMessage";

        $mail->send();
        echo "Enquiry sent successfully!";
    } catch (Exception $e) {
        echo "Sorry, Email not sent. Error: {$mail->ErrorInfo}";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Email Form</title>
</head>
<body>
    <h1>Enquiry Form</h1> <br> 
    <form action="https://yourdomain.com/send_mail.php" method="post">

        
        Email:  <input type="email" name="email"  placeholder="Enter Your email" required><br><br>
        Subject:  <input type="text" name="subject" placeholder="Enter Subject" required><br><br>
        Message: <br>
        <textarea name="message" rows="5" cols="50" required></textarea><br><br>
        <input type="submit" name="send" value="Enquiry">
    </form>
</body>
</html>

