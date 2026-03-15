<?php
require_once '../DB Connection/db_connect.php';
session_start();

// Check if restaurant is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

$restaurant_id = $_SESSION['restaurant_id'];

try {
    // Get only unread notifications sorted by created_at DESC
    $query = "SELECT n.id, n.order_id, n.notification_type, n.title, n.message, n.is_read, n.created_at, o.status as order_status
              FROM order_notifications n
              LEFT JOIN orders o ON n.order_id = o.id
              WHERE n.restaurant_id = ? 
              AND n.is_read = 0
              ORDER BY n.created_at DESC 
              LIMIT 50";  // Limit to last 50 notifications

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $restaurant_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        // Format the timestamp
        $row['created_at'] = date('M j, Y g:i A', strtotime($row['created_at']));
        $notifications[] = $row;
    }

    // Get count of unread notifications
    $unreadQuery = "SELECT COUNT(*) as unread_count 
                    FROM order_notifications 
                    WHERE restaurant_id = ? AND is_read = 0";
    $unreadStmt = $conn->prepare($unreadQuery);
    $unreadStmt->bind_param("i", $restaurant_id);
    $unreadStmt->execute();
    $unreadResult = $unreadStmt->get_result();
    $unreadCount = $unreadResult->fetch_assoc()['unread_count'];

    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'unread_count' => $unreadCount
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching notifications: ' . $e->getMessage()
    ]);
}

$conn->close();
