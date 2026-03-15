<?php
// api/auth/forgot_password.php

require_once '../../DB Connection/db_connect.php';
require_once '../../libs/PHPMailer/PHPMailer.php';
require_once '../../libs/PHPMailer/SMTP.php';
require_once '../../libs/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// *** FIX: Set a consistent timezone ***
date_default_timezone_set('Asia/Kathmandu');

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['username']) || empty($data['username'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'A valid username is required.']);
    exit;
}

$username = $data['username'];

try {
    // Find the customer's email using their username
    $stmt = $conn->prepare("
        SELECT c.email 
        FROM customers c
        JOIN users u ON c.user_id = u.user_id
        WHERE u.username = ?
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
        $email = $customer['email'];

        // Generate a 6-digit OTP
        $otp = rand(100000, 999999);
        $expiry_time = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Delete any old OTPs for this email
        $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt_delete->bind_param("s", $email);
        $stmt_delete->execute();
        $stmt_delete->close();

        // Insert the new OTP into the database
        $stmt_insert = $conn->prepare("INSERT INTO password_resets (email, otp_code, expires_at) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $email, $otp, $expiry_time);
        $stmt_insert->execute();
        $stmt_insert->close();

        // --- Send the email using PHPMailer ---
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'joshihem110@gmail.com'; // Your Gmail address
            $mail->Password   = 'vxbi imsw zion wsew';   // Your App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            //Recipients
            $mail->setFrom('joshihem110@gmail.com', 'FoodHub Support');
            $mail->addAddress($email);

            //Content
            $mail->isHTML(true);
            $mail->Subject = 'Your Password Reset Code';
            $mail->Body    = 'Your password reset code is: <b>' . $otp . '</b>. It will expire in 10 minutes.';

            $mail->send();
        } catch (Exception $e) {
            throw new Exception("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'OTP sent successfully.', 'email' => $email]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'No account exists for this username.']);
    }

    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()]);
}

$conn->close();
