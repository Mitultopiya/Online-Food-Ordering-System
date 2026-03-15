<?php
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
session_start();

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required']);
    exit;
}

if (!isset($_GET['customer_id'])) {
    echo json_encode(['error' => 'Customer ID is required']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];
$customerId = $_GET['customer_id'];

try {
    $customerData = null;
    $orders = [];

    // First, get customer basic information
    $customerSql = "
        SELECT 
            c.id AS customer_id,
            c.full_name,
            c.email,
            c.phone,
            c.address,
            COUNT(DISTINCT o.id) as total_orders,
            COALESCE(SUM(op.amount), 0) as total_spent,
            MAX(o.order_date_time) as last_order_date
        FROM customers c
        LEFT JOIN orders o ON c.id = o.customer_id AND o.restaurant_id = ?
        LEFT JOIN order_payments op ON o.id = op.order_id
        WHERE c.id = ?
        GROUP BY c.id, c.full_name, c.email, c.phone, c.address
    ";

    // Then, get their order history
    $ordersSql = "
        SELECT 
            o.id AS order_id,
            o.order_date_time,
            op.amount as total_amount,
            o.status,
            o.cancel_remark,
            op.payment_method,
            op.payment_status,
            odi.delivery_address,
            GROUP_CONCAT(
                CONCAT(
                    oi.quantity, 'x ', 
                    mi.name, ' (रु', 
                    oi.amount, ')'
                ) SEPARATOR '; '
            ) as order_items
        FROM orders o
        LEFT JOIN order_payments op ON o.id = op.order_id
        LEFT JOIN order_delivery_info odi ON o.id = odi.order_id
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
        WHERE o.customer_id = ? AND o.restaurant_id = ?
        GROUP BY o.id, o.order_date_time, op.amount, o.status, op.payment_method, op.payment_status, odi.delivery_address, o.cancel_remark
        ORDER BY o.order_date_time DESC
    ";

    // Get customer details
    $customerStmt = $conn->prepare($customerSql);
    if (!$customerStmt) {
        throw new Exception("Failed to prepare customer query: " . $conn->error);
    }

    $customerStmt->bind_param('ii', $restaurantId, $customerId);
    if (!$customerStmt->execute()) {
        throw new Exception("Failed to execute customer query: " . $customerStmt->error);
    }

    $customerResult = $customerStmt->get_result();
    $customerData = $customerResult->fetch_assoc();
        
    if (!$customerData) {
        throw new Exception("Customer not found");
    }

    // Format customer data
    $customerData['last_order_date'] = $customerData['last_order_date'] ? 
        date('Y-m-d h:i A', strtotime($customerData['last_order_date'])) : 'N/A';
    $customerData['total_spent'] = number_format($customerData['total_spent'], 2);

    $customerStmt->close();

    // Get order history
    $orders = [];
    if ($ordersStmt = $conn->prepare($ordersSql)) {
        $ordersStmt->bind_param('ii', $customerId, $restaurantId);
        
        if ($ordersStmt->execute()) {
            $ordersResult = $ordersStmt->get_result();
            
            while ($order = $ordersResult->fetch_assoc()) {
                // Format order data
                $order['order_date_time'] = date('Y-m-d h:i A', strtotime($order['order_date_time']));
                $order['total_amount'] = number_format($order['total_amount'], 2);
                $orders[] = $order;
            }
        } else {
            throw new Exception("Failed to fetch order history");
        }
        $ordersStmt->close();
    }

    // Combine all data
    $response = [
        'success' => true,
        'customer' => $customerData,
        'orders' => $orders
    ];

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch customer details: ' . $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>