<?php // fetch_order_status_distribution.php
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
                status,
                COUNT(*) as count
            FROM orders 
            WHERE restaurant_id = ? 
            AND order_date_time BETWEEN ? AND ?
            GROUP BY status";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $restaurant_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['success' => true, 'data' => $data]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();
