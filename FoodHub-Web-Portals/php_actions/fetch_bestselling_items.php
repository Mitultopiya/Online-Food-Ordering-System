<?php // fetch_bestselling_items.php
session_start();
require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit;
}

$restaurant_id = $_SESSION['restaurant_id'];
$range = $_GET['range'] ?? '30';
$date = $_GET['date'] ?? date('Y-m-d');

// --- Standardized Date Range Calculation ---
$end_date = date('Y-m-d 23:59:59');
switch ($range) {
    case 'today':
        $start_date = date('Y-m-d 00:00:00');
        break;
    case '7':
        $start_date = date('Y-m-d 00:00:00', strtotime('-6 days'));
        break;
    case '30':
        $start_date = date('Y-m-d 00:00:00', strtotime('-29 days'));
        break;
    case 'custom':
        $start_date = date('Y-m-d 00:00:00', strtotime($date));
        $end_date = date('Y-m-d 23:59:59', strtotime($date));
        break;
    default: // 'all'
        $start_date = '1970-01-01 00:00:00';
}
// --- End of Date Range Calculation ---

try {
    $sql = "SELECT 
                mi.id as item_id,
                mi.name as item_name,
                mi.category_id,
                c.category_name,
                COUNT(DISTINCT o.id) as order_count,
                SUM(oi.quantity) as total_quantity,
                SUM(oi.amount) as total_revenue,
                MAX(o.order_date_time) as last_ordered
            FROM menu_items mi
            LEFT JOIN category c ON mi.category_id = c.category_id
            INNER JOIN order_items oi ON mi.id = oi.menu_item_id
            INNER JOIN orders o ON oi.order_id = o.id AND o.restaurant_id = ?
            WHERE mi.restaurant_id = ? 
            AND o.order_date_time BETWEEN ? AND ?
            GROUP BY mi.id, mi.name, mi.category_id, c.category_name
            HAVING SUM(oi.quantity) > 0
            ORDER BY total_quantity DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $restaurant_id, $restaurant_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $bestsellers = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $bestsellers
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch bestselling items: ' . $e->getMessage()
    ]);
}

$conn->close();
