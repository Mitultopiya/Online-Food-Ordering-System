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

// Validate input
if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'Staff ID is required']);
    exit();
}

$restaurant_id = $_SESSION['restaurant_id'];
$staff_id = intval($_GET['id']);

// Fetch staff details
$stmt = $conn->prepare("
    SELECT 
        id,
        name,
        gender,
        role,
        email,
        phone,
        address,
        joining_date,
        working_hours,
        salary,
        status AS is_active,
        id_proof_type,
        id_proof_number
    FROM restaurants_staffs 
    WHERE id = ? AND restaurant_id = ?
");
$stmt->bind_param("ii", $staff_id, $restaurant_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Staff member not found']);
    exit();
}

$staff = $result->fetch_assoc();

// Format the dates for proper display
$staff['joining_date'] = date('Y-m-d', strtotime($staff['joining_date']));

// Format salary as a float value
if (!empty($staff['salary'])) {
    $staff['salary'] = floatval($staff['salary']);
}

// Convert status to boolean for easier frontend handling
$staff['is_active'] = (bool)$staff['is_active'];

echo json_encode([
    'success' => true,
    'staff' => $staff
]);

$stmt->close();
$conn->close();
