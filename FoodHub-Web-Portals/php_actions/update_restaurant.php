<?php
// File: php_actions/update_restaurant.php
// Description: Handles updating a restaurant's details.
// It validates the incoming data, updates the database record, and logs the action.

session_start();
header('Content-Type: application/json');
ini_set('display_errors', 1); // Temporarily display errors for debugging
error_reporting(E_ALL); // Report all types of errors

require_once '../DB Connection/db_connect.php'; // Adjust path as per your project structure
require_once 'log_activity.php'; // Include the logging function

$response = ['success' => false, 'message' => 'An unexpected error occurred.'];

// Authentication check: Ensure a super admin is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['super_admin_id'])) {
    $response['message'] = 'Authentication required to perform this action.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        $response['message'] = 'JSON decoding failed: ' . json_last_error_msg();
        error_log("JSON Decode Error in update_restaurant.php: " . json_last_error_msg() . " Raw data: " . $json_data);
    } elseif (!is_array($data)) {
        $response['message'] = 'Invalid JSON data format received (not an array or object).';
        error_log("Invalid JSON data format (not array/object): " . print_r($data, true));
    } else {
        // JSON decoded successfully, proceed with validation
        $id = $data['id'] ?? null;
        $owner_name = $data['owner_name'] ?? null;
        $restaurant_name = $data['restaurant_name'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? null;
        $location = $data['location'] ?? null;
        $pan_no = $data['pan_no'] ?? null;
        $status = $data['status'] ?? null;

        if (
            $id === null || filter_var($id, FILTER_VALIDATE_INT) === false ||
            $owner_name === null || empty($owner_name) ||
            $restaurant_name === null || empty($restaurant_name) ||
            $email === null || filter_var($email, FILTER_VALIDATE_EMAIL) === false ||
            $phone === null || empty($phone) ||
            $location === null || empty($location) ||
            $pan_no === null || empty($pan_no) ||
            $status === null || filter_var($status, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2]]) === false
        ) {
            $response['message'] = 'Invalid or missing restaurant data in payload.';
            error_log("Validation failed for restaurant update. Data: " . print_r($data, true));
        } else {
            try {
                // Database update logic
                $sql = "UPDATE restaurants SET owner_name = ?, restaurant_name = ?, email = ?, phone = ?, location = ?, pan_no = ?, status = ? WHERE id = ?";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("ssssssii", $owner_name, $restaurant_name, $email, $phone, $location, $pan_no, $status, $id);
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {

                            // --- LOG THE ACTIVITY ---
                            $loggedInUserId = $_SESSION['user_id'];
                            $actionType = "Restaurant Management";
                            $actionDescription = "Updated details for restaurant '" . htmlspecialchars($restaurant_name, ENT_QUOTES, 'UTF-8') . "' (ID: {$id}).";
                            log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
                            // --- END LOGGING ---

                            $response['success'] = true;
                            $response['message'] = 'Restaurant updated successfully.';
                        } else {
                            $response['message'] = 'No changes were made or the restaurant was not found.';
                        }
                    } else {
                        $response['message'] = 'Failed to execute update: ' . $stmt->error;
                        error_log("Update restaurant execute failed: " . $stmt->error);
                    }
                    $stmt->close();
                } else {
                    $response['message'] = 'Failed to prepare statement: ' . $conn->error;
                    error_log("Prepare update restaurant failed: " . $conn->error);
                }
            } catch (Throwable $e) { // Catch all errors and exceptions
                $response['message'] = 'Server error during database operation: ' . $e->getMessage();
                error_log("Restaurant update server error: " . $e->getMessage());
            }
        }
    }
}

// Close the database connection only if it was successfully opened
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

echo json_encode($response);
exit();
