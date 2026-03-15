<?php
// api/auth/forgot_password.php (for Admins)

require_once '../DB Connection/db_connect.php';
require_once '../libs/PHPMailer/PHPMailer.php';
require_once '../libs/PHPMailer/SMTP.php';
require_once '../libs/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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
$email = null;

try {
    // --- Step 1: Find the user's email ---
    // First, check if it's a super admin
    $stmt = $conn->prepare("
        SELECT sa.email 
        FROM super_admins sa
        JOIN users u ON sa.user_id = u.user_id
        WHERE u.username = ?
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        $email = $admin['email'];
    } else {
        // If not a super admin, check if it's a restaurant admin
        $stmt_res = $conn->prepare("
            SELECT r.email 
            FROM restaurants r
            JOIN users u ON r.user_id = u.user_id
            WHERE u.username = ?
        ");
        $stmt_res->bind_param("s", $username);
        $stmt_res->execute();
        $result_res = $stmt_res->get_result();
        if ($result_res->num_rows > 0) {
            $restaurant = $result_res->fetch_assoc();
            $email = $restaurant['email'];
        }
        $stmt_res->close();
    }
    $stmt->close();

    // --- Step 2: If an email was found, send the OTP ---
    if ($email) {
        $otp = rand(100000, 999999);
        $expiry_time = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // *** FIX: Correctly bind the parameter before executing ***
        $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt_delete->bind_param("s", $email);
        $stmt_delete->execute();
        $stmt_delete->close();

        $stmt_insert = $conn->prepare("INSERT INTO password_resets (email, otp_code, expires_at) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $email, $otp, $expiry_time);
        $stmt_insert->execute();
        $stmt_insert->close();

        // --- Send the email ---
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'joshihem110@gmail.com';
            $mail->Password   = 'vxbi imsw zion wsew';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('joshihem110@gmail.com', 'FoodHub Support');
            $mail->addAddress($email);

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
        // If no user was found in either table
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'No account exists for this username.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()]);
}

$conn->close();
