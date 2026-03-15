<?php
session_start();
require_once '../DB Connection/db_connect.php';

// Check if user is logged in and has restaurant access
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'error' => 'User not logged in'
    ]);
    exit;
}

// Check if the user is a restaurant admin
$checkRoleQuery = "SELECT role_id FROM users WHERE user_id = ? AND role_id = 2";
$checkStmt = $conn->prepare($checkRoleQuery);
$checkStmt->bind_param("i", $_SESSION['user_id']);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'error' => 'Access denied. User is not a restaurant admin.'
    ]);
    exit;
}

try {
    // Get the user_id from session
    $user_id = $_SESSION['user_id'];

    // Prepare the SQL query to fetch both user and restaurant details
    $sql = "SELECT 
                u.user_id,
                u.username,
                u.role_id,
                r.role,
                res.id as restaurant_id,
                res.restaurant_name,
                res.owner_name,
                res.email,
                res.phone,
                res.location,
                res.pan_no,
                res.pan_image,
                res.logo,
                res.status,
                res.created_at as restaurant_created_at,
                res.active_status
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            INNER JOIN restaurants res ON u.user_id = res.user_id
            WHERE u.user_id = ? AND u.status = 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $restaurantDetails = $result->fetch_assoc();

        // Format the creation date
        if ($restaurantDetails['restaurant_created_at']) {
            $restaurantDetails['restaurant_created_at'] = date('Y-m-d H:i:s', strtotime($restaurantDetails['restaurant_created_at']));
        }

        // Add pan image URL if exists
        if ($restaurantDetails['pan_image']) {
            $restaurantDetails['pan_image'] = '../' . $restaurantDetails['pan_image'];
        }

        // Add logo URL if exists
        //if ($restaurantDetails['logo']) {
        //$restaurantDetails['logo'] = $restaurantDetails['logo']; // Use the path as stored in DB
        //}

        // Return the response
        $response = [
            'success' => true,
            'restaurant' => $restaurantDetails
        ];
    } else {
        $response = [
            'success' => false,
            'error' => 'Restaurant not found'
        ];
    }

    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error fetching restaurant details: ' . $e->getMessage()
    ]);
}

$conn->close();
