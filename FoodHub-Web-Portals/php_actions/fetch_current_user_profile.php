<?php
// File: php_actions/fetch_current_user_profile.php
// Description: Fetches the complete profile for the currently logged-in super admin.

session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Check if the super admin is logged in
if (!isset($_SESSION['super_admin_id'])) {
    // Not logged in, send an error
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$admin_id = $_SESSION['super_admin_id'];
$user_id = $_SESSION['user_id'];

// SQL query to get the super admin's details along with the username from the users table
$sql = "SELECT sa.id, sa.full_name, sa.email, sa.profile_img, u.username 
        FROM super_admins sa
        JOIN users u ON sa.user_id = u.user_id
        WHERE sa.id = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Database prepare failed: ' . $conn->error]);
    exit();
}

$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $profile_data = $result->fetch_assoc();
    // Send the profile data as JSON
    echo json_encode($profile_data);
} else {
    // If no data is found, which shouldn't happen for a logged-in user
    echo json_encode(['error' => 'User profile not found.']);
}

$stmt->close();
$conn->close();
?>