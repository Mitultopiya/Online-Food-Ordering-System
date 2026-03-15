<?php
// File: php_actions/update_customer.php
// Description: Handles updating a customer's details.
// It validates the incoming data, updates the database record, and logs the action.

session_start();
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DB Connection/db_connect.php'; // Adjust path as per your project structure
require_once 'log_activity.php'; // Include the logging function

$response = ['success' => false, 'message' => 'Invalid request.'];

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

    $id = $data['id'] ?? null;
    $full_name = $data['full_name'] ?? null;
    $email = $data['email'] ?? null;
    $phone = $data['phone'] ?? null;
    $address = $data['address'] ?? null;
    $status = $data['status'] ?? null; // Ensure status is handled as int/tinyint

    // Basic validation
    if (
        $id === null || !filter_var($id, FILTER_VALIDATE_INT) ||
        $full_name === null || empty($full_name) ||
        $email === null || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === null || empty($phone) ||
        $address === null || empty($address) ||
        $status === null || !filter_var($status, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]])
    ) // Assuming status is 0 or 1
    {
        $response['message'] = 'Invalid or missing customer data.';
    } else {
        try {
            $sql = "UPDATE customers SET full_name = ?, email = ?, phone = ?, address = ?, status = ? WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("ssssii", $full_name, $email, $phone, $address, $status, $id);
                if ($stmt->execute()) {
                    if ($stmt->affected_rows > 0) {

                        // --- LOG THE ACTIVITY ---
                        $loggedInUserId = $_SESSION['user_id'];
                        $actionType = "Customer Management";
                        $actionDescription = "Updated details for customer '" . htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8') . "' (ID: {$id}).";
                        log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
                        // --- END LOGGING ---

                        $response['success'] = true;
                        $response['message'] = 'Customer updated successfully.';
                    } else {
                        $response['message'] = 'No changes were made or the customer was not found.';
                    }
                } else {
                    $response['message'] = 'Failed to execute update: ' . $stmt->error;
                    error_log("Update customer failed: " . $stmt->error);
                }
                $stmt->close();
            } else {
                $response['message'] = 'Failed to prepare statement: ' . $conn->error;
                error_log("Prepare update customer failed: " . $conn->error);
            }
        } catch (Throwable $e) {
            $response['message'] = 'Server error: ' . $e->getMessage();
            error_log("Customer update server error: " . $e->getMessage());
        }
    }
}

$conn->close();
echo json_encode($response);
exit();
?>