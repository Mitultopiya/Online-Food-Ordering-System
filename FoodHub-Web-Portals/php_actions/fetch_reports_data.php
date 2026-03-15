<?php
session_start();
header('Content-Type: application/json');

// Include the database connection file
require_once '../DB Connection/db_connect.php';

// Check if the restaurant is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Restaurant not logged in.']);
    exit();
}

$restaurant_id = $_SESSION['restaurant_id'];

// --- Helper function to handle database queries ---
function executeQuery($conn, $sql, $params = [], $types = "")
{
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // Handle prepare error
        return ['error' => 'Prepare statement failed: ' . $conn->error];
    }
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        // Handle execute error
        return ['error' => 'Execute statement failed: ' . $stmt->error];
    }
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}


// --- 1. Revenue Analytics ---
$revenue_sql = "
    SELECT
        SUM(CASE WHEN DATE(o.order_date_time) = CURDATE() THEN p.amount ELSE 0 END) as daily_revenue,
        SUM(CASE WHEN YEAR(o.order_date_time) = YEAR(CURDATE()) AND MONTH(o.order_date_time) = MONTH(CURDATE()) THEN p.amount ELSE 0 END) as monthly_revenue,
        SUM(CASE WHEN YEAR(o.order_date_time) = YEAR(CURDATE()) THEN p.amount ELSE 0 END) as yearly_revenue
    FROM orders o
    JOIN order_payments p ON o.id = p.order_id
    WHERE o.restaurant_id = ? AND o.status = 'completed' AND p.payment_status = 'paid'";

$revenue_result = executeQuery($conn, $revenue_sql, [$restaurant_id], "i");
$revenue_analytics = $revenue_result->fetch_assoc();


// --- 2. Best Selling Items ---
$best_selling_sql = "
    SELECT
        mi.name,
        SUM(oi.quantity) as total_quantity_sold
    FROM order_items oi
    JOIN menu_items mi ON oi.menu_item_id = mi.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.restaurant_id = ? AND o.status = 'completed'
    GROUP BY mi.name
    ORDER BY total_quantity_sold DESC
    LIMIT 10";

$best_selling_result = executeQuery($conn, $best_selling_sql, [$restaurant_id], "i");
$best_selling_items = [];
while ($row = $best_selling_result->fetch_assoc()) {
    $best_selling_items[] = $row;
}


// --- 3. Order Status Ratio ---
$order_ratio_sql = "
    SELECT
        status,
        COUNT(*) as count
    FROM orders
    WHERE restaurant_id = ?
    GROUP BY status";

$order_ratio_result = executeQuery($conn, $order_ratio_sql, [$restaurant_id], "i");
$order_status_ratio = [];
while ($row = $order_ratio_result->fetch_assoc()) {
    $order_status_ratio[$row['status']] = $row['count'];
}

// --- Consolidate all data ---
$response = [
    'success' => true,
    'revenue_analytics' => $revenue_analytics,
    'best_selling_items' => $best_selling_items,
    'order_status_ratio' => $order_status_ratio
];

echo json_encode($response);

$conn->close();
