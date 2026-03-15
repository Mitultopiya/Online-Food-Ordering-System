<?php
// File: php_actions/add_super_admin.php
// Description: Handles adding a new super admin. Connects to the database,
// validates input, and inserts new records into both the 'users' and 'super_admins' tables
// within a transaction to ensure data integrity. Also logs the activity.

session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
require_once 'log_activity.php'; // Include the logging function

$response = ['success' => false, 'message' => 'An unknown error occurred.'];

// Authentication check: Ensure a super admin is logged in to perform this action
if (!isset($_SESSION['user_id']) || !isset($_SESSION['super_admin_id'])) {
    $response['message'] = 'Authentication required to perform this action.';
    echo json_encode($response);
    exit;
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // --- FIX: Read the raw JSON input stream sent from the updated JavaScript ---
    $data = json_decode(file_get_contents('php://input'), true);

    // Check if JSON decoding was successful
    if (json_last_error() !== JSON_ERROR_NONE) {
        $response['message'] = 'Invalid data format received.';
        echo json_encode($response);
        exit;
    }

    // Get data from the decoded JSON
    $full_name = $data['full_name'] ?? '';
    $username = $data['username'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $role_id = 1; // Super Admin role_id is always 1

    // --- Server-side Validation ---
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $response['message'] = 'Please fill in all required fields.';
        echo json_encode($response);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email format provided.';
        echo json_encode($response);
        exit;
    }

    // Hash the password for secure storage
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // --- Database Transaction ---
    $conn->begin_transaction();

    try {
        // Step 1: Insert the new user into the 'users' table
        $sql_user = "INSERT INTO users (username, password, role_id) VALUES (?, ?, ?)";
        $stmt_user = $conn->prepare($sql_user);
        $stmt_user->bind_param("ssi", $username, $hashed_password, $role_id);
        $stmt_user->execute();

        $user_id = $conn->insert_id;
        if ($user_id == 0) {
            throw new Exception("Failed to create user record.");
        }

        // Step 2: Insert the new admin details into the 'super_admins' table
        $sql_admin = "INSERT INTO super_admins (user_id, full_name, email) VALUES (?, ?, ?)";
        $stmt_admin = $conn->prepare($sql_admin);
        $stmt_admin->bind_param("iss", $user_id, $full_name, $email);
        $stmt_admin->execute();

        $conn->commit();

        // --- LOG THE ACTIVITY ---
        $loggedInUserId = $_SESSION['user_id'];
        $actionType = "Admin Management";
        $actionDescription = "Added new super admin '" . htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8') . "' (Username: " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . ").";
        log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
        // --- END LOGGING ---

        $response['success'] = true;
        $response['message'] = 'New super admin added successfully!';

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        if ($conn->errno == 1062) {
            $response['message'] = 'This username or email is already registered. Please choose another.';
        } else {
            $response['message'] = 'Database error: ' . $exception->getMessage();
        }
    } finally {
        if (isset($stmt_user))
            $stmt_user->close();
        if (isset($stmt_admin))
            $stmt_admin->close();
    }

} else {
    $response['message'] = 'Invalid request method.';
}

$conn->close();
echo json_encode($response);
?>