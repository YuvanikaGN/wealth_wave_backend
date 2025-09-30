<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// require 'vendor/autoload.php'; // adjust if needed

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Get raw JSON body
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';

$response = array();

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['status'] = false;
    $response['message'] = "Invalid email";
    echo json_encode($response);
    exit();
}

// Generate OTP
$otp = rand(1000, 9999);

// Send email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'wealthwaveapplication@gmail.com';
    $mail->Password   = 'vhjn gppw qiyc avut';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('your_email@gmail.com', 'Wealth Wave');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP for Password Reset';
    $mail->Body    = "<h3>Your OTP is: <strong>$otp</strong></h3><p>Valid for 10 minutes.</p>";

    $mail->send();

    $response['status'] = true;
    $response['message'] = 'OTP sent successfully';
    $response['otp'] = $otp;
} catch (Exception $e) {
    $response['status'] = false;
    $response['message'] = "Mailer Error: " . $mail->ErrorInfo;
}

echo json_encode($response);
?>
