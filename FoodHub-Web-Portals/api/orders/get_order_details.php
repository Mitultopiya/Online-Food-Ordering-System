<?php
// api/orders/get_order_details.php

// Include the database connection file
require_once '../../DB Connection/db_connect.php';

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

// --- 1. VALIDATE THE REQUEST ---

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method. Please use GET.']);
    exit;
}

// The order ID should be passed as a URL parameter (e.g., ?order_id=1)
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'A valid order_id is required.']);
    exit;
}

$order_id = intval($_GET['order_id']);

// --- 2. FETCH ORDER DETAILS FROM DATABASE ---

try {
    // --- Step A: Get main order details ---
    $stmt = $conn->prepare("
        SELECT 
            o.id AS order_id, o.status AS order_status, o.order_date_time, o.cancel_remark,
            r.restaurant_name, r.location AS restaurant_location,
            p.amount AS total_amount, p.payment_method, p.payment_status,
            d.delivery_address
        FROM orders AS o
        JOIN restaurants AS r ON o.restaurant_id = r.id
        JOIN order_payments AS p ON o.id = p.order_id
        JOIN order_delivery_info AS d ON o.id = d.order_id
        WHERE o.id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
        $stmt->close();
        exit;
    }
    $order_details = $result->fetch_assoc();
    $stmt->close();

    // --- Step B: Get the items for this order ---
    $stmt = $conn->prepare("
        SELECT 
            oi.quantity, oi.price AS price_per_item, oi.amount,
            mi.name AS item_name, mi.img AS item_image
        FROM order_items AS oi
        JOIN menu_items AS mi ON oi.menu_item_id = mi.id
        WHERE oi.order_id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items_result = $stmt->get_result();

    $items = [];
    while ($row = $items_result->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt->close();

    // Add the items array to the main order details
    $order_details['items'] = $items;

    // --- 3. SEND A SUCCESS RESPONSE ---
    http_response_code(200); // OK
    echo json_encode([
        'status' => 'success',
        'data' => $order_details
    ]);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
