<?php
// File: php_actions/change_password.php
// Description: Allows the logged-in super admin to change their password and logs the action.

session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
require_once 'log_activity.php'; // Include the logging function

// Check if the super admin is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// --- Validation ---
if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all password fields.']);
    exit();
}
if ($new_password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'New passwords do not match.']);
    exit();
}
if (strlen($new_password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long.']);
    exit();
}

// --- Database Operations ---
// First, verify the current password and ensure the user is a super admin
$sql = "SELECT u.password 
        FROM users u 
        INNER JOIN super_admins sa ON sa.user_id = u.user_id 
        WHERE u.user_id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param("i", $user_id);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Database error during execution: ' . $stmt->error]);
    $stmt->close();
    exit();
}
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($current_password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// Current password is correct, now update to the new one
$new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password only for super admin users
$sql = "UPDATE users u 
        INNER JOIN super_admins sa ON sa.user_id = u.user_id 
        SET u.password = ? 
        WHERE u.user_id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error during update: ' . $conn->error]);
    exit();
}
$stmt->bind_param("si", $new_hashed_password, $user_id);

if ($stmt->execute()) {
    // --- LOG THE ACTIVITY ---
    $loggedInUserId = $_SESSION['user_id'];
    $actionType = "Account Security";
    $actionDescription = "Changed account password.";
    log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
    // --- END LOGGING ---

    echo json_encode(['success' => true, 'message' => 'Password changed successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update password.']);
}

$stmt->close();
$conn->close();
