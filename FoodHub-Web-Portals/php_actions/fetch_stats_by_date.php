<?php
session_start();
require_once '../DB Connection/db_connect.php';

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

$restaurant_id = $_SESSION['restaurant_id'];
$date_range = $_GET['date_range'] ?? 'all';
$specific_date = $_GET['specific_date'] ?? '';

// Initialize response array
$response = [
    'total_orders' => 0,
    'total_revenue' => 0,
    'completed_orders' => 0,
    'avg_order_value' => 0
];

try {
    $where_clause = '';
    $params = [];
    $types = '';

    // Add restaurant_id to params
    $params[] = $restaurant_id;
    $types .= 'i';

    // Build date filter based on selection
    switch ($date_range) {
        case 'today':
            $where_clause = "AND DATE(o.order_date_time) = CURDATE()";
            break;
        case '7':
            $where_clause = "AND o.order_date_time >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case '30':
            $where_clause = "AND o.order_date_time >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            break;
        case 'custom':
            if ($specific_date) {
                $where_clause = "AND DATE(o.order_date_time) = ?";
                $params[] = $specific_date;
                $types .= 's';
            }
            break;
    }

    // Build the main query
    $sql = "SELECT 
        COUNT(DISTINCT o.id) as total_orders,
        COUNT(DISTINCT CASE WHEN o.status = 'completed' THEN o.id END) as completed_orders,
        COALESCE(SUM(CASE WHEN o.status = 'completed' THEN op.amount END), 0) as total_revenue
    FROM orders o
    LEFT JOIN order_payments op ON o.id = op.order_id
    WHERE o.restaurant_id = ? $where_clause";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    // Calculate statistics
    $response['total_orders'] = (int)$result['total_orders'];
    $response['total_revenue'] = (float)$result['total_revenue'];
    $response['completed_orders'] = (int)$result['completed_orders'];
    $response['avg_order_value'] = $response['completed_orders'] > 0
        ? $response['total_revenue'] / $response['completed_orders']
        : 0;

    echo json_encode([
        'success' => true,
        'data' => $response
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
