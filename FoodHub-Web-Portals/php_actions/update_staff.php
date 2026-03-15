<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in and is a restaurant admin
if (!isset($_SESSION['restaurant_id']) || $_SESSION['user_role_id'] != 2) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Include database connection
require_once '../DB Connection/db_connect.php';

try {
    // Get form data
    $staff_id = $_POST['staff_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $role = $_POST['role'] ?? '';
    $joining_date = $_POST['joining_date'] ?? '';
    $salary = $_POST['salary'] ?? '';
    $working_hours = $_POST['working_hours'] ?? '';
    $id_proof_type = $_POST['id_proof_type'] ?? '';
    $id_proof_number = $_POST['id_proof_number'] ?? '';

    // Validate required fields
    if (empty($staff_id) || empty($name) || empty($phone) || empty($role) || empty($joining_date)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit();
    }

    // Validate phone number format
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid 10-digit phone number']);
        exit();
    }

    // Validate email if provided
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit();
    }

    // Check if staff exists and belongs to this restaurant
    $check_query = "SELECT id FROM restaurants_staffs WHERE id = ? AND restaurant_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ii", $staff_id, $_SESSION['restaurant_id']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Staff member not found']);
        exit();
    }

    // Check if phone number is already used by another staff member
    $phone_check_query = "SELECT id FROM restaurants_staffs WHERE phone = ? AND restaurant_id = ? AND id != ?";
    $phone_check_stmt = $conn->prepare($phone_check_query);
    $phone_check_stmt->bind_param("sii", $phone, $_SESSION['restaurant_id'], $staff_id);
    $phone_check_stmt->execute();
    $phone_check_result = $phone_check_stmt->get_result();

    if ($phone_check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Phone number is already registered with another staff member']);
        exit();
    }

    // Check if email is already used by another staff member (if email is provided)
    if (!empty($email)) {
        $email_check_query = "SELECT id FROM restaurants_staffs WHERE email = ? AND restaurant_id = ? AND id != ?";
        $email_check_stmt = $conn->prepare($email_check_query);
        $email_check_stmt->bind_param("sii", $email, $_SESSION['restaurant_id'], $staff_id);
        $email_check_stmt->execute();
        $email_check_result = $email_check_stmt->get_result();

        if ($email_check_result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email address is already registered with another staff member']);
            exit();
        }
    }

    // Update staff information
    $update_query = "UPDATE restaurants_staffs SET 
        name = ?, 
        gender = ?, 
        phone = ?, 
        email = ?, 
        address = ?, 
        role = ?, 
        joining_date = ?, 
        salary = ?, 
        working_hours = ?, 
        id_proof_type = ?, 
        id_proof_number = ?
        WHERE id = ? AND restaurant_id = ?";

    $update_stmt = $conn->prepare($update_query);
    if ($update_stmt === false) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }

    $update_stmt->bind_param(
        "sssssssssssii",
        $name,
        $gender,
        $phone,
        $email,
        $address,
        $role,
        $joining_date,
        $salary,
        $working_hours,
        $id_proof_type,
        $id_proof_number,
        $staff_id,
        $_SESSION['restaurant_id']
    );

    if ($update_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Staff information updated successfully']);
    } else {
        throw new Exception('Failed to update staff information');
    }
} catch (Exception $e) {
    error_log("Error updating staff: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while updating staff information']);
}

$conn->close();
