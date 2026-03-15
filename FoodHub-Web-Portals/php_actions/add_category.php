<?php
session_start();
require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');

// Check if user is logged in and is a restaurant admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role_id'] != 2) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get restaurant_id from session or database
$restaurant_id = $_SESSION['restaurant_id'] ?? null;
if (!$restaurant_id) {
    echo json_encode(['success' => false, 'message' => 'Restaurant not found']);
    exit;
}

// Get input data
$data = json_decode(file_get_contents('php://input'), true);
$category_name = trim($data['category_name'] ?? '');
$description = trim($data['description'] ?? '');

// Validate input
if (empty($category_name)) {
    echo json_encode(['success' => false, 'message' => 'Category name is required']);
    exit;
}

try {
    // Insert new category
    $stmt = $conn->prepare("INSERT INTO category (restaurant_id, category_name, description, status) VALUES (?, ?, ?, 1)");
    $stmt->bind_param("iss", $restaurant_id, $category_name, $description);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $new_category_id = $stmt->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Category added successfully',
            'category' => [
                'category_id' => $new_category_id,
                'category_name' => $category_name
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add category']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
