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

// Get the item ID from the POST data
$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id']) || !filter_var($data['id'], FILTER_VALIDATE_INT)) {
    echo json_encode(['success' => false, 'message' => 'Invalid menu item ID.']);
    exit;
}

$itemId = $data['id'];
$restaurantId = $_SESSION['restaurant_id'];

// Soft delete: Update the status to 0 (inactive) instead of deleting the row
$sql = "UPDATE menu_items SET status = 0 WHERE id = ? AND restaurant_id = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $itemId, $restaurantId);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Menu item has been deleted.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item not found or you do not have permission to delete it.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete menu item.']);
    }
    $stmt->close();
} else {
    error_log("Failed to prepare statement: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}

$conn->close();
?>