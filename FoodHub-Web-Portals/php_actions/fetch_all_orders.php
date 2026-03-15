<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];
$allOrders = [];

$sql = "SELECT 
            o.id,
            c.full_name as customer_name,
            op.amount as total_amount,
            o.status,
            o.order_date_time
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        JOIN order_payments op ON o.id = op.order_id
        WHERE o.restaurant_id = ?
        ORDER BY o.order_date_time DESC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $restaurantId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $allOrders[] = $row;
    }
    $stmt->close();
} else {
    echo json_encode(['error' => 'Database query failed.']);
    exit;
}

$conn->close();
echo json_encode($allOrders);
?>