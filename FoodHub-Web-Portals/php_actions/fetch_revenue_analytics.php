<?php // fetch_revenue_analytics.php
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
$period = $_GET['view_by'] ?? 'daily';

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

switch ($period) {
    case 'yearly':
        $dateFormat = "%Y";
        break;
    case 'monthly':
        $dateFormat = "%Y-%m";
        break;
    default: // daily
        $dateFormat = "%Y-%m-%d";
}

try {
    $sql = "SELECT 
        DATE_FORMAT(o.order_date_time, ?) as date,
        COALESCE(SUM(CASE WHEN op.payment_status = 'paid' THEN op.amount ELSE 0 END), 0) as paid_revenue
    FROM orders o
    LEFT JOIN order_payments op ON o.id = op.order_id
    WHERE o.restaurant_id = ? 
    AND o.order_date_time BETWEEN ? AND ?
    GROUP BY date
    ORDER BY date ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siss", $dateFormat, $restaurant_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $data
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch analytics data: ' . $e->getMessage()
    ]);
}

$conn->close();
?>