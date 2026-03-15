<?php
// api/auth/register.php

// Corrected: Include the database connection file. It provides the $conn variable.
require_once '../../DB Connection/db_connect.php';

// Set response headers to specify that the content type is JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

// --- 1. VALIDATE THE REQUEST ---

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method. Please use POST.']);
    exit;
}

// Get the JSON data sent from the mobile app
$data = json_decode(file_get_contents('php://input'), true);

// --- 2. VALIDATE THE INPUT DATA ---

// Check for the presence of all required fields
$required_fields = ['full_name', 'email', 'phone', 'address', 'username', 'password'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => "Field '{$field}' is required."]);
        exit;
    }
}

// --- 3. PROCESS THE REGISTRATION (DATABASE OPERATIONS) ---

// Start a database transaction using MySQLi
$conn->begin_transaction();

try {
    // Check if the username or email already exists
    // Using prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT u.user_id FROM users u JOIN customers c ON u.user_id = c.user_id WHERE u.username = ? OR c.email = ?");
    $stmt->bind_param("ss", $data['username'], $data['email']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode(['status' => 'error', 'message' => 'Username or email already exists.']);
        $conn->rollback(); // Rollback the transaction
        $stmt->close();
        exit;
    }
    $stmt->close();

    // --- Securely hash the password ---
    $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
    $customer_role_id = 3; // '3' is for Customer

    // --- Insert into `users` table ---
    $stmt = $conn->prepare("INSERT INTO users (username, password, role_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $data['username'], $hashed_password, $customer_role_id);
    $stmt->execute();

    // Get the ID of the newly created user
    $new_user_id = $conn->insert_id;
    $stmt->close();

    // --- Insert into `customers` table ---
    $stmt = $conn->prepare("INSERT INTO customers (user_id, full_name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $new_user_id, $data['full_name'], $data['email'], $data['phone'], $data['address']);
    $stmt->execute();
    $stmt->close();

    // If both inserts were successful, commit the transaction
    $conn->commit();

    // --- 4. SEND A SUCCESS RESPONSE ---
    http_response_code(201); // Created
    echo json_encode([
        'status' => 'success',
        'message' => 'User registered successfully.',
        'user_id' => $new_user_id
    ]);
} catch (Exception $e) {
    // If any error occurs, roll back the transaction
    $conn->rollback();

    // Send a generic server error response
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
