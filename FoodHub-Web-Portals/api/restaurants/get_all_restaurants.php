<?php
// api/restaurants/get_all_restaurants.php

// Include the database connection file
require_once '../../DB Connection/db_connect.php';

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

// --- 1. VALIDATE THE REQUEST ---

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method. Please use GET.']);
    exit;
}

// --- 2. FETCH RESTAURANTS FROM DATABASE ---

try {
    // Select all restaurants that are approved (status = 1) and active (active_status = 1)
    // This ensures customers only see restaurants that are ready to take orders.
    $query = "SELECT id, owner_name, restaurant_name, email, phone, location, logo FROM restaurants WHERE status = 1 AND active_status = 1";

    $result = $conn->query($query);

    if ($result === false) {
        // Handle query error
        throw new Exception("Failed to execute query: " . $conn->error);
    }

    $restaurants = [];
    // Fetch all results into an associative array
    while ($row = $result->fetch_assoc()) {
        $restaurants[] = $row;
    }

    // --- 3. SEND A SUCCESS RESPONSE ---
    http_response_code(200); // OK
    echo json_encode([
        'status' => 'success',
        'count' => count($restaurants),
        'data' => $restaurants
    ]);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
