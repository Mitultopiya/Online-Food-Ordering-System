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
if (
    !isset($_POST['name']) || !isset($_POST['role']) || !isset($_POST['email']) ||
    !isset($_POST['phone']) || !isset($_POST['gender']) || !isset($_POST['address'])
) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit();
}

$restaurant_id = $_SESSION['restaurant_id'];
$name = trim($_POST['name']);
$gender = trim($_POST['gender']);
$role = trim($_POST['role']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$joining_date = isset($_POST['joining_date']) ? $_POST['joining_date'] : date('Y-m-d');
$salary = isset($_POST['salary']) ? floatval($_POST['salary']) : 0.00;
$id_proof_type = isset($_POST['id_proof_type']) ? trim($_POST['id_proof_type']) : null;
$id_proof_number = isset($_POST['id_proof_number']) ? trim($_POST['id_proof_number']) : null;
$working_hours = isset($_POST['working_hours']) ? trim($_POST['working_hours']) : null;
$status = 1; // Active by default

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email format']);
    exit();
}

// Check if email already exists for this restaurant
$stmt = $conn->prepare("SELECT id FROM restaurants_staffs WHERE restaurant_id = ? AND email = ?");
$stmt->bind_param("is", $restaurant_id, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'error' => 'A staff member with this email already exists']);
    exit();
}

// Insert new staff member
$stmt = $conn->prepare("INSERT INTO restaurants_staffs (restaurant_id, name, gender, role, email, phone, address, joining_date, salary, id_proof_type, id_proof_number, working_hours, status) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssssssdsssi", $restaurant_id, $name, $gender, $role, $email, $phone, $address, $joining_date, $salary, $id_proof_type, $id_proof_number, $working_hours, $status);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Staff member added successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to add staff member: ' . $stmt->error]);
}


$stmt->close();
$conn->close();
