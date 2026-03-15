<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Basic validation
$required_fields = ['id', 'name', 'category_id', 'price', 'description'];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
        exit;
    }
}

$itemId = $_POST['id'];
$name = $_POST['name'];
$categoryId = $_POST['category_id'];
$price = $_POST['price'];
$description = $_POST['description'];
$is_available = isset($_POST['is_available']) ? 1 : 0;
$restaurantId = $_SESSION['restaurant_id'];

// Image handling logic would go here if a new image is uploaded

$sql = "UPDATE menu_items SET 
            name = ?, 
            category_id = ?, 
            description = ?, 
            price = ?, 
            is_available = ?
        WHERE 
            id = ? AND restaurant_id = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("sisdiii", $name, $categoryId, $description, $price, $is_available, $itemId, $restaurantId);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Menu item updated successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No changes were made or item not found.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update menu item.']);
    }
    $stmt->close();
} else {
    error_log("Failed to prepare statement: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}

$conn->close();
?>