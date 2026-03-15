<?php
// api/orders/get_order_history.php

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

// The customer ID should be passed as a URL parameter (e.g., ?customer_id=1)
if (!isset($_GET['customer_id']) || !is_numeric($_GET['customer_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'A valid customer_id is required.']);
    exit;
}

$customer_id = intval($_GET['customer_id']);

// --- 2. FETCH ORDER HISTORY FROM DATABASE ---

try {
    // This query joins the orders with restaurants and payments to get all necessary info
    $stmt = $conn->prepare("
        SELECT 
            o.id AS order_id,
            o.status AS order_status,
            o.order_date_time,
            r.restaurant_name,
            r.logo AS restaurant_logo,
            p.amount AS total_amount,
            p.payment_method,
            p.payment_status
        FROM orders AS o
        JOIN restaurants AS r ON o.restaurant_id = r.id
        JOIN order_payments AS p ON o.id = p.order_id
        WHERE o.customer_id = ?
        ORDER BY o.order_date_time DESC
    ");

    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();

    // --- 3. SEND A SUCCESS RESPONSE ---
    http_response_code(200); // OK
    echo json_encode([
        'status' => 'success',
        'count' => count($orders),
        'data' => $orders
    ]);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// Close the database connection
$conn->close();
