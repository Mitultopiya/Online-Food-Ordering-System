<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check: Ensure a restaurant admin is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

// Validate that an ID is provided
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    echo json_encode(['error' => 'Invalid menu item ID provided.']);
    exit;
}

$itemId = $_GET['id'];
$restaurantId = $_SESSION['restaurant_id'];

// SQL to fetch a specific menu item, ensuring it belongs to the logged-in restaurant
$sql = "SELECT 
            mi.*, 
            c.category_name
        FROM 
            menu_items mi
        JOIN 
            category c ON mi.category_id = c.category_id
        WHERE 
            mi.id = ? 
            AND mi.restaurant_id = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $itemId, $restaurantId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $item = $result->fetch_assoc();
        echo json_encode($item);
    } else {
        // The item does not exist or does not belong to this restaurant
        echo json_encode(['error' => 'Menu item not found or access denied.']);
    }
    $stmt->close();
} else {
    error_log("Failed to prepare statement: " . $conn->error);
    echo json_encode(['error' => 'Database query failed.']);
}

$conn->close();
?>