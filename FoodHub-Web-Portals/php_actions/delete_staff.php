<?php
session_start();
header('Content-Type: application/json');

// Include database connection
require_once('../DB Connection/db_connect.php');

// Check if user is logged in and is a restaurant admin
if (!isset($_SESSION['restaurant_id']) || $_SESSION['user_role_id'] != 2) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

// Get the staff ID from the URL
$staff_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$restaurant_id = $_SESSION['restaurant_id'];

if ($staff_id === 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid staff ID']);
    exit();
}

// Check if staff exists and belongs to this restaurant
$stmt = $conn->prepare("SELECT name FROM restaurants_staffs WHERE id = ? AND restaurant_id = ?");
$stmt->bind_param("ii", $staff_id, $restaurant_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Staff member not found']);
    exit();
}

$staff = $result->fetch_assoc();
$staff_name = $staff['name'];

// Deactivate the staff member by setting status to 0
$stmt = $conn->prepare("UPDATE restaurants_staffs SET status = 0 WHERE id = ? AND restaurant_id = ?");
$stmt->bind_param("ii", $staff_id, $restaurant_id);

if ($stmt->execute()) {
    // Log the activity
    $activity_description = "Deleted staff member: $staff_name";
    $stmt = $conn->prepare("INSERT INTO user_activity_log (user_id, activity_description) VALUES (?, ?)");
    $stmt->bind_param("is", $_SESSION['user_id'], $activity_description);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Staff member deactivated successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to delete staff member']);
}

$stmt->close();
$conn->close();
