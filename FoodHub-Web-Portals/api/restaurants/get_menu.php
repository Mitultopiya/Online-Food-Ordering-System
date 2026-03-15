<?php
// api/restaurants/get_menu.php

// Include the database connection file
require_once '../../DB Connection/db_connect.php';

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

// --- 1. VALIDATE THE REQUEST AND GET RESTAURANT ID ---

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method. Please use GET.']);
    exit;
}

// The restaurant ID should be passed as a URL parameter (e.g., ?id=1)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'A valid restaurant ID is required.']);
    exit;
}

$restaurant_id = intval($_GET['id']);

// --- 2. FETCH MENU DATA FROM DATABASE ---

try {
    // First, get the restaurant's details
    $stmt = $conn->prepare("SELECT id, restaurant_name, location, logo FROM restaurants WHERE id = ? AND status = 1 AND active_status = 1");
    $stmt->bind_param("i", $restaurant_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(['status' => 'error', 'message' => 'Restaurant not found or is not active.']);
        $stmt->close();
        exit;
    }
    $restaurant_details = $result->fetch_assoc();
    $stmt->close();

    // Now, get all categories for this restaurant
    $stmt = $conn->prepare("SELECT category_id, category_name FROM category WHERE restaurant_id = ? AND status = 1 ORDER BY category_name ASC");
    $stmt->bind_param("i", $restaurant_id);
    $stmt->execute();
    $categories_result = $stmt->get_result();

    $menu = [];
    while ($category = $categories_result->fetch_assoc()) {
        // For each category, get its menu items
        $item_stmt = $conn->prepare("SELECT id, name, description, price, img, is_available FROM menu_items WHERE category_id = ? AND status = 1");
        $item_stmt->bind_param("i", $category['category_id']);
        $item_stmt->execute();
        $items_result = $item_stmt->get_result();

        $items = [];
        while ($item = $items_result->fetch_assoc()) {
            $items[] = $item;
        }
        $item_stmt->close();

        // Add the items to their category
        $category['items'] = $items;
        $menu[] = $category;
    }
    $stmt->close();

    // --- 3. SEND A SUCCESS RESPONSE ---
    http_response_code(200); // OK
    echo json_encode([
        'status' => 'success',
        'data' => [
            'restaurant_details' => $restaurant_details,
            'menu' => $menu
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
