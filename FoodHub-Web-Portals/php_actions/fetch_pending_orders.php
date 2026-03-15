<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check: Ensure a restaurant admin is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];
$ordersArray = [];

// SQL to get all pending orders for the restaurant
$sql = "SELECT 
            o.id, 
            o.order_date_time,
            c.full_name as customer_name,
            odi.delivery_address,
            op.amount as total_amount,
            op.payment_method,
            op.payment_status
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        JOIN order_delivery_info odi ON o.id = odi.order_id
        JOIN order_payments op ON o.id = op.order_id
        WHERE o.restaurant_id = ? AND o.status = 'pending'
        ORDER BY o.order_date_time ASC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $restaurantId);
    $stmt->execute();
    $result = $stmt->get_result();

    $orderIds = [];
    while ($row = $result->fetch_assoc()) {
        $ordersArray[$row['id']] = $row;
        $ordersArray[$row['id']]['items'] = [];
        $orderIds[] = $row['id'];
    }
    $stmt->close();

    // Now fetch the items for these orders
    if (!empty($orderIds)) {
        $ids_string = implode(',', array_fill(0, count($orderIds), '?'));
        $sql_items = "SELECT 
                        oi.order_id, 
                        oi.quantity, 
                        mi.name 
                    FROM order_items oi
                    JOIN menu_items mi ON oi.menu_item_id = mi.id
                    WHERE oi.order_id IN ($ids_string)";

        if ($stmt_items = $conn->prepare($sql_items)) {
            // Dynamically bind parameters
            $types = str_repeat('i', count($orderIds));
            $stmt_items->bind_param($types, ...$orderIds);
            $stmt_items->execute();
            $result_items = $stmt_items->get_result();

            while ($item_row = $result_items->fetch_assoc()) {
                $ordersArray[$item_row['order_id']]['items'][] = $item_row;
            }
            $stmt_items->close();
        }
    }
} else {
    echo json_encode(['error' => 'Database query failed.']);
    exit;
}

$conn->close();
// Re-index the array to be a simple JSON array
echo json_encode(array_values($ordersArray));
?>