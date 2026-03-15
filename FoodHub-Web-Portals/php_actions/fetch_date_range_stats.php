<?php // fetch_date_range_stats.php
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
        COUNT(DISTINCT o.id) as total_orders,
        COUNT(DISTINCT CASE WHEN o.status = 'completed' THEN o.id END) as completed_orders,
        COUNT(DISTINCT CASE WHEN op.payment_status = 'paid' THEN o.id END) as paid_orders_count,
        COALESCE(SUM(CASE WHEN op.payment_status = 'paid' THEN op.amount ELSE 0 END), 0) as total_revenue
    FROM orders o
    LEFT JOIN order_payments op ON o.id = op.order_id
    WHERE o.restaurant_id = ? 
    AND o.order_date_time BETWEEN ? AND ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $restaurant_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $stats = $result->fetch_assoc();

    // Calculate average order value based on paid orders
    $stats['avg_order_value'] = ($stats['paid_orders_count'] > 0)
        ? ($stats['total_revenue'] / $stats['paid_orders_count'])
        : 0;

    echo json_encode([
        'success' => true,
        'data' => $stats
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
