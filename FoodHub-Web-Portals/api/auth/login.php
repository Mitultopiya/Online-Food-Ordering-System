<?php
// api/auth/login.php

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

if (empty($data['username']) || empty($data['password'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'Username and password are required.']);
    exit;
}

// --- 3. PROCESS THE LOGIN ---

try {
    // Find the user by their username
    $stmt = $conn->prepare("SELECT user_id, username, password, role_id FROM users WHERE username = ?");
    $stmt->bind_param("s", $data['username']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // User not found
        http_response_code(401); // Unauthorized
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password.']);
        $stmt->close();
        exit;
    }

    $user = $result->fetch_assoc();
    $stmt->close();

    // --- Verify the password ---
    // Compare the provided password with the hashed password from the database
    if (!password_verify($data['password'], $user['password'])) {
        // Password does not match
        http_response_code(401); // Unauthorized
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password.']);
        exit;
    }

    // --- Fetch user profile based on role_id ---
    $user_profile = null;
    $role_id = $user['role_id'];
    $user_id = $user['user_id'];

    if ($role_id == 1) { // Super Admin
        $stmt = $conn->prepare("SELECT * FROM super_admins WHERE user_id = ?");
    } elseif ($role_id == 2) { // Restaurant Admin
        $stmt = $conn->prepare("SELECT * FROM restaurants WHERE user_id = ?");
    } elseif ($role_id == 3) { // Customer
        $stmt = $conn->prepare("SELECT * FROM customers WHERE user_id = ?");
    }

    if (isset($stmt)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $profile_result = $stmt->get_result();
        if ($profile_result->num_rows > 0) {
            $user_profile = $profile_result->fetch_assoc();
        }
        $stmt->close();
    }

    // --- 4. SEND A SUCCESS RESPONSE ---
    http_response_code(200); // OK
    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful.',
        'user_data' => [
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'role_id' => $user['role_id'],
            'profile' => $user_profile
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
