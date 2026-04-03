<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json'); // Important for AJAX JSON

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $details = trim($_POST['details'] ?? '');

    if (empty($name) || empty($email) || empty($details)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dmpadleads@gmail.com';
        $mail->Password   = 'woautgvanllqxlfm';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('dmpadleads@gmail.com', 'Website Query');
        $mail->addReplyTo($email, $name);
        // $mail->addAddress('prachitomer4567@gmail.com');
        $mail->addAddress('anshusingh9629@gmail.com');
        // $mail->addAddress('vinayak@gaplgroup.com');

        $mail->Subject = 'New Contact Form Submission';
        $mail->Body    = "Name: $name\nEmail: $email\nPhone: $phone\nMessage:\n$details";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Message sent!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Mailer Error: ' . $mail->ErrorInfo]);
    }
}
