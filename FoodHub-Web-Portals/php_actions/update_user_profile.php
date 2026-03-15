<?php
// File: php_actions/update_user_profile.php
// Description: Updates the profile information (name, email, profile image) for the logged-in super admin and logs the action.

session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
require_once 'log_activity.php'; // Include the logging function

$response = ['success' => false, 'message' => 'An unknown error occurred.'];

// Check if the super admin is logged in
if (!isset($_SESSION['super_admin_id']) || !isset($_SESSION['user_id'])) {
    $response['message'] = 'Not authenticated.';
    echo json_encode($response);
    exit();
}

$admin_id = $_SESSION['super_admin_id'];
$user_id = $_SESSION['user_id'];
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$profile_img_url = null;

// Validate inputs
if (empty($full_name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Invalid input provided.';
    echo json_encode($response);
    exit();
}

// --- Handle File Upload ---
if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
    $target_dir = "../uploads/profile_images/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $imageFileType = strtolower(pathinfo($_FILES["profile_img"]["name"], PATHINFO_EXTENSION));
    $new_filename = "admin_" . $admin_id . "_" . time() . "." . $imageFileType;
    $target_file = $target_dir . $new_filename;

    // Basic validation
    $check = getimagesize($_FILES["profile_img"]["tmp_name"]);
    if ($check === false) {
        $response['message'] = 'File is not an image.';
        echo json_encode($response);
        exit();
    }
    if ($_FILES["profile_img"]["size"] > 5000000) { // 5MB limit
        $response['message'] = 'Sorry, your file is too large.';
        echo json_encode($response);
        exit();
    }
    if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
        $response['message'] = 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.';
        echo json_encode($response);
        exit();
    }

    // Attempt to upload file
    if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
        // We store the relative path from the HTML file's perspective
        $profile_img_url = "uploads/profile_images/" . $new_filename;
    } else {
        $response['message'] = 'Sorry, there was an error uploading your file.';
        echo json_encode($response);
        exit();
    }
}

// --- Update Database ---
$conn->begin_transaction();

try {
    // If a new image was uploaded, update the URL. Otherwise, keep the old one.
    if ($profile_img_url) {
        $sql = "UPDATE super_admins SET full_name = ?, email = ?, profile_img = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $full_name, $email, $profile_img_url, $admin_id);
    } else {
        $sql = "UPDATE super_admins SET full_name = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $full_name, $email, $admin_id);
    }

    $stmt->execute();

    // Check if the update was successful
    if ($stmt->affected_rows > 0 || $profile_img_url) {

        // --- LOG THE ACTIVITY ---
        $actionType = "Account Management";
        $actionDescription = "Updated personal profile information.";
        if ($profile_img_url) {
            $actionDescription .= " A new profile image was uploaded.";
        }
        log_activity($conn, $user_id, $actionType, $actionDescription);
        // --- END LOGGING ---

        $conn->commit();
        $response = ['success' => true, 'message' => 'Profile updated successfully!'];
        if ($profile_img_url) {
            $response['new_image_url'] = $profile_img_url;
        }
        echo json_encode($response);
    } else {
        // No rows were changed, but not necessarily an error (could be same data)
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'No changes were made to the profile.']);
    }
    $stmt->close();

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}

$conn->close();
?>