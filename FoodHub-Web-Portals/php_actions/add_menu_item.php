<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check: Ensure a restaurant admin is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// --- Data Validation ---
$required_fields = ['name', 'category_id', 'price'];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
        exit;
    }
}

$restaurantId = $_SESSION['restaurant_id'];
$name = $_POST['name'];
$categoryId = $_POST['category_id'];
$price = $_POST['price'];
$description = $_POST['description'] ?? ''; // Description is optional
$is_available = isset($_POST['is_available']) ? 1 : 0;
$imagePath = null;

// --- Image Upload Handling ---
if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/menu_images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageFileType = strtolower(pathinfo($_FILES["img"]["name"], PATHINFO_EXTENSION));
    $uniqueFileName = uniqid() . '_' . time() . '.' . $imageFileType;
    $targetFilePath = $uploadDir . $uniqueFileName;

    // Allow certain file formats
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
    if (in_array($imageFileType, $allowTypes)) {
        // Upload file to server
        if (move_uploaded_file($_FILES["img"]["tmp_name"], $targetFilePath)) {
            $imagePath = 'uploads/menu_images/' . $uniqueFileName; // Path to store in DB
        } else {
            echo json_encode(['success' => false, 'message' => 'Sorry, there was an error uploading your file.']);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Sorry, only JPG, JPEG, PNG, & GIF files are allowed.']);
        exit;
    }
}

// --- Database Insertion ---
$sql = "INSERT INTO menu_items (restaurant_id, name, category_id, description, price, img, is_available) VALUES (?, ?, ?, ?, ?, ?, ?)";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("isisdsi", $restaurantId, $name, $categoryId, $description, $price, $imagePath, $is_available);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Menu item added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add menu item to the database.']);
    }
    $stmt->close();
} else {
    error_log("Failed to prepare statement: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
}

$conn->close();
?>