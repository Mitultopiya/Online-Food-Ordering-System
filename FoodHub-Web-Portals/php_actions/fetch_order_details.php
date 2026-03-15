<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    echo json_encode(['error' => 'Invalid order ID.']);
    exit;
}

$orderId = $_GET['id'];
$restaurantId = $_SESSION['restaurant_id'];
$orderDetails = [];

// Fetch main order details
$sql = "SELECT 
            o.id,
            o.status,
            o.order_date_time,
            o.cancel_remark,
            c.full_name as customer_name,
            c.phone as customer_phone,
            odi.delivery_address,
            op.amount as total_amount,
            op.payment_method,
            op.payment_status
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        JOIN order_delivery_info odi ON o.id = odi.order_id
        JOIN order_payments op ON o.id = op.order_id
        WHERE o.id = ? AND o.restaurant_id = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $orderId, $restaurantId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $orderDetails = $result->fetch_assoc();
        $orderDetails['items'] = [];
    } else {
        echo json_encode(['error' => 'Order not found or access denied.']);
        exit;
    }
    $stmt->close();
} else {
    echo json_encode(['error' => 'Database query failed.']);
    exit;
}

// Fetch order items
$sql_items = "SELECT 
                oi.quantity,
                oi.price,
                oi.amount,
                mi.name as item_name
            FROM order_items oi
            JOIN menu_items mi ON oi.menu_item_id = mi.id
            WHERE oi.order_id = ?";

if ($stmt_items = $conn->prepare($sql_items)) {
    $stmt_items->bind_param("i", $orderId);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();
    while ($item_row = $result_items->fetch_assoc()) {
        $orderDetails['items'][] = $item_row;
    }
    $stmt_items->close();
}

$conn->close();
echo json_encode($orderDetails);
?>