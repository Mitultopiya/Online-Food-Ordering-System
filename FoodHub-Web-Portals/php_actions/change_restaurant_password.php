<?php
session_start();
require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');

// Check if restaurant user is logged in
if (!isset($_SESSION['restaurant_id']) || !isset($_SESSION['user_role_id']) || $_SESSION['user_role_id'] != 2) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated as restaurant']);
    exit;
}

// Get JSON data from request
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['current_password']) || !isset($data['new_password'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$restaurant_id = $_SESSION['restaurant_id'];
$current_password = $data['current_password'];
$new_password = $data['new_password'];

// Basic validation
if (strlen($new_password) < 6) {
    echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters long']);
    exit;
}

// First get the user_id from restaurants table
$stmt = $conn->prepare("SELECT user_id FROM restaurants WHERE id = ?");
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Restaurant account not found']);
    exit;
}

$restaurant = $result->fetch_assoc();
$user_id = $restaurant['user_id'];

// Now fetch the current password from users table
$stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Verify current password
if (!password_verify($current_password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
    exit;
}

// Hash new password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password in users table
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("si", $hashed_password, $user_id);

if ($stmt->execute()) {
    // Log the password change activity
    $activity_type = "password_change";
    $description = "Restaurant password changed successfully";

    $log_stmt = $conn->prepare("INSERT INTO activity_log (user_id, action_type, action_description) VALUES (?, ?, ?)");
    $log_stmt->bind_param("iss", $user_id, $activity_type, $description);
    $log_stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Password has been updated successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update password. Please try again.'
    ]);
}

// Close statements and connection
if (isset($log_stmt)) $log_stmt->close();
$stmt->close();
$conn->close();
