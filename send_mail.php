<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $phone = isset($_POST['phone']) ? strip_tags(trim($_POST['phone'])) : '';
    $subject = isset($_POST['subject']) ? strip_tags(trim($_POST['subject'])) : 'New Contact Form Submission';
    $product = isset($_POST['product']) ? strip_tags(trim($_POST['product'])) : '';
    $quantity = isset($_POST['quantity']) ? strip_tags(trim($_POST['quantity'])) : '';
    $message = isset($_POST['message']) ? strip_tags(trim($_POST['message'])) : '';

    if (empty($name) || empty($email) || empty($phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    $mail = new PHPMailer(true);

    // Capture debug output
    $debugOutput = '';
    $mail->Debugoutput = function($str, $level) use (&$debugOutput) {
        $debugOutput .= "$level: $str\n";
    };

    try {
        // --- SMTP CONFIGURATION ---
        $mail->SMTPDebug  = SMTP::DEBUG_SERVER; 
        $mail->isSMTP();
        $mail->Host       = 'smtp.example.com';               // Change to your SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@example.com';         // Change to your email
        $mail->Password   = 'your-password';                  // Change to your App Password
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Check if placeholders are still present
        if ($mail->Host === 'smtp.example.com' || $mail->Username === 'your-email@example.com') {
            throw new Exception("SMTP settings not configured. Please edit send_mail.php with your real credentials.");
        }

        // Recipients
        $mail->setFrom($mail->Username, 'KMS Technologies Contact Form');
        $mail->addAddress('info@kmstechnologies.co.in', 'KMS Technologies');
        $mail->addReplyTo($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Contact Form: $subject";
        
        $email_body = "
            <h2>New Message from KMS Technologies Contact Form</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> +91 $phone</p>
            <p><strong>Product:</strong> $product</p>
            <p><strong>Quantity:</strong> $quantity</p>
            <p><strong>Subject:</strong> $subject</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br($message) . "</p>
        ";

        $mail->Body    = $email_body;
        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: +91 $phone\nProduct: $product\nQuantity: $quantity\nSubject: $subject\n\nMessage:\n$message";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Your message has been sent successfully!']);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error', 
            'message' => "Message could not be sent. Error: {$mail->ErrorInfo}",
            'debug' => $debugOutput
        ]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
