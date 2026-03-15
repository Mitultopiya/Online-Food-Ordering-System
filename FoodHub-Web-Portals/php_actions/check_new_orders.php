<?php
require_once '../DB Connection/db_connect.php';
require_once 'notification_handlers.php';
session_start();

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

$restaurant_id = $_SESSION['restaurant_id'];

try {
    // Start transaction
    $conn->begin_transaction();

    // Check for new pending orders that haven't been notified
    $pendingQuery = "SELECT o.*, c.full_name as customer_name, p.amount as total_amount
                    FROM orders o 
                    JOIN customers c ON o.customer_id = c.id 
                    JOIN order_payments p ON o.id = p.order_id
                    LEFT JOIN order_notifications n ON o.id = n.order_id 
                        AND n.notification_type = 'new_order'
                    WHERE o.restaurant_id = ? 
                    AND o.status = 'pending'
                    AND n.id IS NULL";

    $stmt = $conn->prepare($pendingQuery);
    $stmt->bind_param("i", $restaurant_id);
    $stmt->execute();
    $pendingResult = $stmt->get_result();

    // Create notifications for new pending orders
    while ($order = $pendingResult->fetch_assoc()) {
        createNewOrderNotification(
            $restaurant_id,
            $order['id'],
            $order['customer_name'],
            $order['total_amount']
        );
    }

    // Check for newly completed orders that haven't been notified
    $completedQuery = "SELECT o.*, c.full_name as customer_name 
                      FROM orders o 
                      JOIN customers c ON o.customer_id = c.id 
                      LEFT JOIN order_notifications n ON o.id = n.order_id 
                          AND n.notification_type = 'order_completed'
                      WHERE o.restaurant_id = ? 
                      AND o.status = 'completed'
                      AND n.id IS NULL";

    $stmt = $conn->prepare($completedQuery);
    $stmt->bind_param("i", $restaurant_id);
    $stmt->execute();
    $completedResult = $stmt->get_result();

    // Create notifications for newly completed orders
    while ($order = $completedResult->fetch_assoc()) {
        createOrderCompletedNotification(
            $restaurant_id,
            $order['id'],
            $order['customer_name']
        );
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Notifications created successfully'
    ]);
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();

    echo json_encode([
        'success' => false,
        'message' => 'Error creating notifications: ' . $e->getMessage()
    ]);
}

$conn->close();
