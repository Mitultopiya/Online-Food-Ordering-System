<?php
session_start();
header('Content-Type: application/json');
require_once('../DB Connection/db_connect.php');

// Security Check: Ensure a restaurant admin is logged in
if (!isset($_SESSION['restaurant_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'error' => 'Authentication required.']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];

try {
    // SQL to get top selling items for the logged-in restaurant, excluding cancelled orders.
    // This query correctly joins menu_items with their order details.
    $sql = "SELECT 
                mi.id as item_id,
                mi.name,
                mi.price,
                COUNT(DISTINCT o.id) as total_orders,
                COALESCE(SUM(oi.quantity), 0) as total_quantity,
                COALESCE(SUM(oi.amount), 0) as total_revenue
            FROM menu_items mi
            LEFT JOIN order_items oi ON mi.id = oi.menu_item_id
            LEFT JOIN orders o ON oi.order_id = o.id AND o.status != 'cancelled'
            WHERE mi.restaurant_id = ?
            GROUP BY mi.id, mi.name, mi.price
            ORDER BY total_quantity DESC, total_revenue DESC
            LIMIT 10";

    if ($stmt = $conn->prepare($sql)) {
        // Bind the logged-in restaurant's ID to the query
        $stmt->bind_param("i", $restaurantId);
        $stmt->execute();
        $result = $stmt->get_result();
        $items = [];

        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        echo json_encode([
            'success' => true,
            'items' => $items
        ]);

        $stmt->close();
    } else {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
