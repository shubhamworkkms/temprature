<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';
    echo "PHPMailer files loaded successfully!<br>";
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    echo "PHPMailer class instantiated successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
