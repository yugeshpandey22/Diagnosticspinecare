<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php'; // Adjust path if needed

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $concern    = trim($_POST['concern'] ?? '');
    $insurance  = trim($_POST['insurance'] ?? '');
    $source_url = trim($_POST['source_url'] ?? 'Not specified');

    if (empty($name) || empty($phone) || empty($concern)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dmpadleads@gmail.com';        // Your Gmail
        $mail->Password   = 'ptiv dorg rqeg ccvu';                // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('info@diagnosticspinecare.com', 'Diagnostic Spine Care');
        $mail->addAddress('newyorkpaindoc@gmail.com');
        $mail->addAddress('anshusingh9629@gmail.com');
        $mail->addAddress('ashishdwivedi.dmp@gmail.com');
        $mail->addReplyTo($email ?: 'noreply@diagnosticspinecare.com', $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Patient Enquiry: ' . $name;
        
        $bodyContent = "
            <h2>New Patient Enquiry</h2>
            <p><strong>Full Name:</strong> {$name}</p>
            <p><strong>Phone Number:</strong> {$phone}</p>
            <p><strong>Email:</strong> " . ($email ?: 'Not provided') . "</p>
            <p><strong>Insurance:</strong> {$insurance}</p>
            <p><strong>Pain Concern:</strong><br>{$concern}</p>
            <hr>
            <p><small>Submitted from: {$source_url}<br>Timestamp: " . date('Y-m-d H:i:s') . "</small></p>
        ";
        
        $mail->Body = $bodyContent;

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Thank you! Your enquiry has been sent successfully.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
