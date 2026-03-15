<?php

/**
 * update_restaurant.php
 * Handles updating restaurant details for the logged-in user.
 * Expects data via POST method, including a file upload for the logo.
 */

// Start the session to access session variables.
session_start();

// Set the header to return JSON content.
header('Content-Type: application/json');

// Include the database connection file.
require_once '../DB Connection/db_connect.php';

$response = ['success' => false, 'message' => 'An unknown error occurred.'];


// --- Authentication Check ---
// Verify if the user is logged in by checking the session.
if (!isset($_SESSION['restaurant_id'])) {
    // If not logged in, send a JSON error response and stop the script.
    echo json_encode([
        'success' => false,
        'error' => 'Authentication required. Please log in.'
    ]);
    exit;
}

// --- Request Method Check ---
// Ensure the request is a POST request.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method. Only POST is accepted.'
    ]);
    exit;
}

// --- Variable Initialization ---
$user_id = $_SESSION['restaurant_id'];
$logo_img_url = null;
$upload_error = false;

// --- Handle File Upload ---
if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
    $target_dir = "../uploads/restaurant_logos/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $imageFileType = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
    $new_filename = "logo_" . $user_id . "_" . time() . "." . $imageFileType;
    $target_file = $target_dir . $new_filename;

    // Basic validation
    $check = getimagesize($_FILES["logo"]["tmp_name"]);
    if ($check === false) {
        $response['message'] = 'File is not an image.';
        echo json_encode($response);
        exit();
    }
    if ($_FILES["logo"]["size"] > 5000000) { // 5MB limit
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
    if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
        // We store the relative path from the HTML file's perspective
        $logo_img_url = "uploads/restaurant_logos/" . $new_filename;
    } else {
        $response['message'] = 'Sorry, there was an error uploading your file.';
        echo json_encode($response);
        exit();
    }
}

// Retrieve data from the POST request.
$restaurant_name = $_POST['restaurant_name'];
$owner_name = $_POST['owner_name'];
$pan_no = $_POST['pan_no'];
$email = $_POST['email'];
$location = $_POST['location'];
$phone = $_POST['phone'];

// --- Database Update ---
try {

    // Start transaction
    $conn->begin_transaction();

    if ($logo_img_url) {

        $sql = "UPDATE restaurants SET restaurant_name = ?, owner_name = ?, pan_no = ?, email = ?, location = ?, phone = ?, logo = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $restaurant_name, $owner_name, $pan_no, $email, $location, $phone, $logo_img_url, $user_id);
    } else {
        $sql = "UPDATE restaurants SET restaurant_name = ?, owner_name = ?, pan_no = ?, email = ?, location = ?, phone = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $restaurant_name, $owner_name, $pan_no, $email, $location, $phone, $user_id);
    }

    $stmt->execute();


    // Check if the update was successful
    if ($stmt->affected_rows > 0 || $logo_img_url) {

        $conn->commit();
        $response = ['success' => true, 'message' => 'Profile updated successfully!'];
        if ($logo_img_url) {
            $response['new_image_url'] = $logo_img_url;
        }
        echo json_encode($response);
    } else {
        // No rows were changed, but not necessarily an error (could be same data)
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
    }
    $stmt->close();
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}

// Close the database connection.
$conn->close();
