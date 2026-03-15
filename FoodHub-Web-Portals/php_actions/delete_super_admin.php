<?php
// File: php_actions/delete_super_admin.php
// Description: Performs a "soft delete" on a super admin by setting their status to 0 (Inactive).
// This is safer than a hard delete as it preserves data and can be reversed. Also logs the action.

session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
require_once 'log_activity.php'; // Include the logging function

$response = ['success' => false, 'message' => 'An unknown error occurred.'];

// Authentication check: Ensure a super admin is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['super_admin_id'])) {
    $response['message'] = 'Authentication required to perform this action.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Decode JSON input from the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // We expect the super_admins.id to be sent for the soft delete
    $id = $data['id'] ?? '';

    if (empty($id)) {
        $response['message'] = 'Admin ID is required for deletion.';
        echo json_encode($response);
        exit;
    }

    // Prevent a user from deactivating themselves
    if ($id == $_SESSION['super_admin_id']) {
        $response['message'] = 'You cannot deactivate your own account.';
        echo json_encode($response);
        exit;
    }

    // First, get the admin's name for a more descriptive log message
    $adminName = "Unknown Admin";
    $name_stmt = $conn->prepare("SELECT full_name FROM super_admins WHERE id = ?");
    if ($name_stmt) {
        $name_stmt->bind_param("i", $id);
        $name_stmt->execute();
        $result = $name_stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $adminName = $row['full_name'];
        }
        $name_stmt->close();
    }

    // SQL to update the status of the admin to 0 (Inactive)
    // This is a "soft delete"
    $sql = "UPDATE super_admins SET status = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Check if any row was actually affected
        if ($stmt->affected_rows > 0) {

            // --- LOG THE ACTIVITY ---
            $loggedInUserId = $_SESSION['user_id'];
            $actionType = "Admin Management";
            $actionDescription = "Deactivated super admin '" . htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') . "' (ID: {$id}).";
            log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
            // --- END LOGGING ---

            $response['success'] = true;
            $response['message'] = 'Admin has been deactivated successfully.';
        } else {
            $response['message'] = 'Admin not found or already inactive.';
        }
    } else {
        $response['message'] = 'Failed to execute the deactivation query.';
    }

    $stmt->close();
} else {
    $response['message'] = 'Invalid request method.';
}

$conn->close();
echo json_encode($response);
?>