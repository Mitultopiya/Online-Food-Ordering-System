<?php
require_once '../DB Connection/db_connect.php';

function createOrderNotification($restaurant_id, $order_id, $type, $title, $message)
{
    global $conn;

    try {
        $query = "INSERT INTO Order_Notifications 
                  (restaurant_id, order_id, notification_type, title, message) 
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            "iisss",
            $restaurant_id,
            $order_id,
            $type,
            $title,
            $message
        );

        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            return true;
        }

        return false;
    } catch (Exception $e) {
        error_log("Error creating notification: " . $e->getMessage());
        return false;
    }
}

// Function to create a new order notification
function createNewOrderNotification($restaurant_id, $order_id, $customer_name, $order_total)
{
    $title = "New Order Received";
    $message = "New order #$order_id received from $customer_name for ₹$order_total";
    return createOrderNotification($restaurant_id, $order_id, 'new_order', $title, $message);
}

// Function to create an order completed notification
function createOrderCompletedNotification($restaurant_id, $order_id, $customer_name)
{
    $title = "Order Completed";
    $message = "Order #$order_id for $customer_name has been completed";
    return createOrderNotification($restaurant_id, $order_id, 'order_completed', $title, $message);
}

// Helper function to get customer name from order_id
function getCustomerNameFromOrder($order_id)
{
    global $conn;

    try {
        $query = "SELECT c.name 
                  FROM orders o 
                  JOIN customers c ON o.customer_id = c.id 
                  WHERE o.id = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            return $row['name'];
        }

        return 'Customer';
    } catch (Exception $e) {
        error_log("Error getting customer name: " . $e->getMessage());
        return 'Customer';
    }
}
