<?php
// api/auth/reset_password.php (for Admins)

require_once '../DB Connection/db_connect.php';

date_default_timezone_set('Asia/Kathmandu');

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

$conn->begin_transaction();

try {
    // --- Step 1: Verify the OTP is valid and not expired ---
    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE email = ? AND otp_code = ? AND expires_at > NOW()");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
        $conn->rollback();
        exit;
    }
    $stmt->close();

    // --- Step 2: Find the user_id associated with the email ---
    $user_id = null;
    // Check super_admins table first
    $stmt_sa = $conn->prepare("SELECT user_id FROM super_admins WHERE email = ?");
    $stmt_sa->bind_param("s", $email);
    $stmt_sa->execute();
    $result_sa = $stmt_sa->get_result();
    if ($result_sa->num_rows > 0) {
        $user_id = $result_sa->fetch_assoc()['user_id'];
    }
    $stmt_sa->close();

    // If not found, check restaurants table
    if ($user_id === null) {
        $stmt_r = $conn->prepare("SELECT user_id FROM restaurants WHERE email = ?");
        $stmt_r->bind_param("s", $email);
        $stmt_r->execute();
        $result_r = $stmt_r->get_result();
        if ($result_r->num_rows > 0) {
            $user_id = $result_r->fetch_assoc()['user_id'];
        }
        $stmt_r->close();
    }

    if ($user_id === null) {
        throw new Exception("Could not find a user account associated with this email.");
    }

    // --- Step 3: Update the user's password in the `users` table ---
    $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt_update->bind_param("si", $new_hashed_password, $user_id);
    $stmt_update->execute();
    $stmt_update->close();

    // --- Step 4: Delete the used OTP from the database ---
    $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
    $stmt_delete->bind_param("s", $email);
    $stmt_delete->execute();
    $stmt_delete->close();

    $conn->commit();

    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Password has been reset successfully.']);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
