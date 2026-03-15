<?php
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

$activities = [];

// This query combines the 3 latest activities from different tables into one feed
$sql = "
(SELECT 
    'restaurant' as type, 
    CONCAT(restaurant_name, ' has registered.') as description, 
    created_at as activity_date 
FROM restaurants 
ORDER BY created_at DESC LIMIT 3)
UNION ALL
(SELECT 
    'customer' as type, 
    CONCAT(full_name, ' has signed up.') as description, 
    u.created_at as activity_date 
FROM customers c
JOIN users u ON c.user_id = u.user_id
ORDER BY u.created_at DESC LIMIT 3)
UNION ALL
(SELECT 
    'order' as type, 
    CONCAT('New order placed for ', r.restaurant_name) as description, 
    order_date_time as activity_date 
FROM orders o
JOIN restaurants r ON o.restaurant_id = r.id
ORDER BY order_date_time DESC LIMIT 3)
ORDER BY activity_date DESC
LIMIT 5;
";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
    echo json_encode($activities);
} else {
    echo json_encode(['error' => 'Failed to fetch recent activities.']);
}

$conn->close();
?>
