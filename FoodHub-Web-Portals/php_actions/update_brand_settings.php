<?php
// File: php_actions/update_brand_settings.php
// Description: Handles updating the brand settings, including the logo.
// It processes form data, handles file uploads, updates the database, and logs the action.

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

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get text data from POST request
    $brand_name = $_POST['brand_name'] ?? '';
    $contact_phone = $_POST['contact_phone'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $office_address = $_POST['office_address'] ?? '';

    $brand_logo_path = '';

    // Handle file upload
    if (isset($_FILES['brand_logo']) && $_FILES['brand_logo']['error'] == 0) {
        $target_dir = "../assets/images/"; // The directory where files should be uploaded
        // Create a unique filename to prevent overwriting existing files
        $file_extension = pathinfo($_FILES["brand_logo"]["name"], PATHINFO_EXTENSION);
        $unique_filename = "logo_" . time() . "." . $file_extension;
        $target_file = $target_dir . $unique_filename;

        // Check if the directory exists, if not create it
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["brand_logo"]["tmp_name"], $target_file)) {
            // The path to store in the database should be relative to the root
            $brand_logo_path = "assets/images/" . $unique_filename;
        } else {
            $response['message'] = 'Sorry, there was an error uploading your file.';
            echo json_encode($response);
            exit;
        }
    }

    // Prepare the SQL update statement
    // If a new logo was uploaded, the query will include the new path.
    // Otherwise, it will only update the text fields.
    if (!empty($brand_logo_path)) {
        $sql = "UPDATE brand_settings SET brand_name = ?, contact_phone = ?, contact_email = ?, office_address = ?, brand_logo = ? WHERE id = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $brand_name, $contact_phone, $contact_email, $office_address, $brand_logo_path);
    } else {
        // If no new logo is uploaded, don't update the brand_logo column
        $sql = "UPDATE brand_settings SET brand_name = ?, contact_phone = ?, contact_email = ?, office_address = ? WHERE id = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $brand_name, $contact_phone, $contact_email, $office_address);
    }

    // Execute the statement and check for success
    if ($stmt && $stmt->execute()) {

        // --- LOG THE ACTIVITY ---
        $loggedInUserId = $_SESSION['user_id'];
        $actionType = "Settings Management";
        $actionDescription = "Updated brand settings.";
        if (!empty($brand_logo_path)) {
            $actionDescription .= " A new logo was uploaded.";
        }
        log_activity($conn, $loggedInUserId, $actionType, $actionDescription);
        // --- END LOGGING ---

        $response['success'] = true;
        $response['message'] = 'Settings updated successfully!';
        if (!empty($brand_logo_path)) {
            $response['new_logo_path'] = $brand_logo_path;
        }
    } else {
        $response['message'] = 'Failed to update settings in the database: ' . $conn->error;
    }

    if ($stmt)
        $stmt->close();
} else {
    $response['message'] = 'Invalid request method.';
}

$conn->close();
echo json_encode($response);
?>