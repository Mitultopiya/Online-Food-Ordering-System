<?php
// File: php_actions/update_super_admin.php
// Description: Updates the details of an existing super admin.
// It can update the full name, email, username, and optionally the password. Also logs the action.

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

    // Get data from the decoded JSON
    $id = $data['id'] ?? ''; // This is the super_admins.id
    $user_id = $data['user_id'] ?? ''; // This is the users.id
    $full_name = $data['full_name'] ?? '';
    $username = $data['username'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? ''; // Password is optional

    // --- Server-side Validation ---
    if (empty($id) || empty($user_id) || empty($full_name) || empty($username) || empty($email)) {
        $response['message'] = 'Required admin details are missing.';
        echo json_encode($response);
        exit;
    }

    // --- Database Transaction ---
    $conn->begin_transaction();
    try {
        // Step 1: Update the 'super_admins' table with the new full name and email
        $stmt_admin = $conn->prepare("UPDATE super_admins SET full_name = ?, email = ? WHERE id = ?");
        $stmt_admin->bind_param("ssi", $full_name, $email, $id);
        $stmt_admin->execute();

        // Step 2: Update the 'users' table
        if (!empty($password)) {
            // If a new password was provided, hash it and update username and password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // CORRECTED: The primary key in the 'users' table is 'id'
            $stmt_user = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
            $stmt_user->bind_param("ssi", $username, $hashed_password, $user_id);
        } else {
            // If no new password was provided, only update the username
            // CORRECTED: The primary key in the 'users' table is 'id'
            $stmt_user = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
            $stmt_user->bind_param("si", $username, $user_id);
        }
        $stmt_user->execute();

        // If all updates were successful, commit the transaction
        $conn->commit();

        // --- LOG THE ACTIVITY ---
        $loggedInUserId = $_SESSION['user_id'];
        $actionType = "Admin Management";
        $actionDescription = "Updated details for super admin '" . htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8') . "' (ID: {$id}).";
        if (!empty($password)) {
            $actionDescription .= " Password was also changed.";
        }
        log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
        // --- END LOGGING ---

        $response['success'] = true;
        $response['message'] = 'Admin details updated successfully!';

    } catch (mysqli_sql_exception $exception) {
        // If any part fails, roll back the transaction
        $conn->rollback();
        if ($conn->errno == 1062) {
            $response['message'] = 'This username or email is already in use by another account.';
        } else {
            $response['message'] = 'Database error during update: ' . $exception->getMessage();
        }
    } finally {
        // Close the prepared statements
        if (isset($stmt_admin))
            $stmt_admin->close();
        if (isset($stmt_user))
            $stmt_user->close();
    }

} else {
    $response['message'] = 'Invalid request method.';
}

// Close the database connection and send the JSON response
$conn->close();
echo json_encode($response);
?>