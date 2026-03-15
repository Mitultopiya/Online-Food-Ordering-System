<?php
// api/auth/reset_password.php

require_once '../../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email'], $data['otp_code'], $data['new_password'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit;
}

$email = $data['email'];
$otp = $data['otp_code'];
$new_password = $data['new_password'];

try {
    // --- Step 1: Verify the OTP ---
    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE email = ? AND otp_code = ? AND expires_at > NOW()");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
        exit;
    }
    $stmt->close();

    // --- Step 2: Update the user's password ---
    $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt_update = $conn->prepare("UPDATE users u JOIN customers c ON u.user_id = c.user_id SET u.password = ? WHERE c.email = ?");
    $stmt_update->bind_param("ss", $new_hashed_password, $email);
    $stmt_update->execute();
    $stmt_update->close();

    // --- Step 3: Delete the used OTP ---
    $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
    $stmt_delete->bind_param("s", $email);
    $stmt_delete->execute();
    $stmt_delete->close();

    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Password has been reset successfully.']);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
