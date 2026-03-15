<?php
require_once '../DB Connection/db_connect.php';
session_start();

// Check if restaurant is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

// Check if notification ID is provided
if (!isset($_POST['notification_id'])) {
    echo json_encode(['success' => false, 'message' => 'Notification ID is required']);
    exit;
}

$restaurant_id = $_SESSION['restaurant_id'];
$notification_id = $_POST['notification_id'];

try {
    // Mark the notification as read, but only if it belongs to the logged-in restaurant
    $query = "UPDATE Order_Notifications 
              SET is_read = 1 
              WHERE id = ? AND restaurant_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $notification_id, $restaurant_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Notification not found or already read'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error marking notification as read: ' . $e->getMessage()
    ]);
}

$conn->close();
