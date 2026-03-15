<?php
// File: php_actions/delete_customer.php
// Description: Handles deactivating (soft deleting) a customer.
// It updates the customer's status to 'Inactive' and logs this action.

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
    // Get the raw POST data (sent as JSON from frontend)
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    $customer_id = $data['id'] ?? null;

    if ($customer_id === null || filter_var($customer_id, FILTER_VALIDATE_INT) === false) {
        $response['message'] = 'Invalid customer ID provided.';
    } else {
        try {
            // First, get the customer's name for a more descriptive log message
            $customerName = "Unknown Customer";
            $name_stmt = $conn->prepare("SELECT full_name FROM customers WHERE id = ?");
            if($name_stmt) {
                $name_stmt->bind_param("i", $customer_id);
                $name_stmt->execute();
                $result = $name_stmt->get_result();
                if($row = $result->fetch_assoc()) {
                    $customerName = $row['full_name'];
                }
                $name_stmt->close();
            }

            // Update customer status to 0 (inactive/soft delete)
            $sql = "UPDATE customers SET status = 0 WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $customer_id);
                if ($stmt->execute()) {
                    if ($stmt->affected_rows > 0) {
                        
                        // --- LOG THE ACTIVITY ---
                        $loggedInUserId = $_SESSION['user_id'];
                        $actionType = "Customer Management";
                        $actionDescription = "Deactivated customer '" . htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') . "' (ID: {$customer_id}).";
                        log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
                        // --- END LOGGING ---

                        $response['success'] = true;
                        $response['message'] = 'Customer deleted successfully.';
                    } else {
                        $response['message'] = 'No changes made. The customer may already be inactive or does not exist.';
                    }
                } else {
                    $response['message'] = 'Failed to execute update: ' . $stmt->error;
                    error_log("Delete customer failed (execute): " . $stmt->error);
                }
                $stmt->close();
            } else {
                $response['message'] = 'Failed to prepare statement: ' . $conn->error;
                error_log("Delete customer failed (prepare): " . $conn->error);
            }
        } catch (Throwable $e) {
            $response['message'] = 'Server error: ' . $e->getMessage();
            error_log("Delete customer server error: " . $e->getMessage());
        }
    }
}

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

echo json_encode($response);
exit();
?>
