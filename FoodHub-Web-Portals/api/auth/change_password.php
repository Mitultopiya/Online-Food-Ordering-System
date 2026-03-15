<?php
// api/auth/change_password.php

require_once '../../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

// --- Validation ---
if (!isset($data['user_id'], $data['current_password'], $data['new_password'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit;
}

$user_id = $data['user_id'];
$current_password = $data['current_password'];
$new_password = $data['new_password'];

try {
    // --- Step 1: Fetch the current hashed password from the database ---
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }

    $user = $result->fetch_assoc();
    $hashed_password_from_db = $user['password'];
    $stmt->close();

    // --- Step 2: Verify if the current password is correct ---
    if (!password_verify($current_password, $hashed_password_from_db)) {
        http_response_code(401); // Unauthorized
        echo json_encode(['status' => 'error', 'message' => 'Incorrect current password.']);
        exit;
    }

    // --- Step 3: Hash the new password and update it in the database ---
    $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $new_hashed_password, $user_id);
    $stmt->execute();
    $stmt->close();

    // --- Success ---
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Password changed successfully.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
