<?php
// api/customers/update_profile.php

// Include the database connection file
require_once '../../DB Connection/db_connect.php';

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

// --- 1. VALIDATE THE REQUEST ---

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method. Please use POST.']);
    exit;
}

// Get the JSON data from the request body
$data = json_decode(file_get_contents('php://input'), true);

// --- 2. VALIDATE THE INPUT DATA ---

if (!isset($data['customer_id']) || !is_numeric($data['customer_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'A valid customer_id is required.']);
    exit;
}

$customer_id = intval($data['customer_id']);

// --- 3. PROCESS THE UPDATE ---

try {
    // Check if the customer exists
    $stmt = $conn->prepare("SELECT id FROM customers WHERE id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(['status' => 'error', 'message' => 'Customer not found.']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Dynamically build the UPDATE query based on the data provided
    $fields_to_update = [];
    $params = [];
    $types = '';

    // Add fields to update if they exist in the request
    if (!empty($data['full_name'])) {
        $fields_to_update[] = "full_name = ?";
        $params[] = $data['full_name'];
        $types .= 's';
    }
    if (!empty($data['email'])) {
        $fields_to_update[] = "email = ?";
        $params[] = $data['email'];
        $types .= 's';
    }
    if (!empty($data['phone'])) {
        $fields_to_update[] = "phone = ?";
        $params[] = $data['phone'];
        $types .= 's';
    }
    if (!empty($data['address'])) {
        $fields_to_update[] = "address = ?";
        $params[] = $data['address'];
        $types .= 's';
    }

    if (count($fields_to_update) === 0) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'No fields provided to update.']);
        exit;
    }

    // Add the customer_id to the end of the params array for the WHERE clause
    $params[] = $customer_id;
    $types .= 'i';

    $query = "UPDATE customers SET " . implode(', ', $fields_to_update) . " WHERE id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    // --- 4. SEND A SUCCESS RESPONSE ---
    http_response_code(200); // OK
    echo json_encode([
        'status' => 'success',
        'message' => 'Profile updated successfully.'
    ]);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
