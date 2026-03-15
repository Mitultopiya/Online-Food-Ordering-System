<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;

// --- FUNCTION TO SEND PUSH NOTIFICATION ---
function sendPushNotification($customerId, $title, $message, $conn)
{
    $serviceAccount = __DIR__ . '/../config/firebase_credentials.json';

    try {
        $factory = (new Factory)->withServiceAccount($serviceAccount);
        $messaging = $factory->createMessaging();

        $stmt = $conn->prepare("SELECT token FROM fcm_tokens WHERE customer_id = ?");
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $token = $row['token'];
            if ($token) {
                // Send a data payload for high-priority delivery
                $message = CloudMessage::withTarget('token', $token)
                    ->withData([
                        'title' => $title,
                        'body' => $message,
                    ]);

                $messaging->send($message);
            }
        }
        $stmt->close();
    } catch (\Exception $e) {
        error_log('FCM Error: ' . $e->getMessage());
    }
}

// Security Check
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['order_id']) || !isset($data['new_status'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
    exit;
}

$orderId = $data['order_id'];
$newStatus = $data['new_status'];
$cancelRemark = isset($data['cancel_remark']) ? $data['cancel_remark'] : null;
$restaurantId = $_SESSION['restaurant_id'];

// Validate the new status - 'completed' is removed
$allowed_statuses = ['preparing', 'delivering', 'cancelled'];
if (!in_array($newStatus, $allowed_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status provided.']);
    exit;
}

$conn->begin_transaction();

try {
    // First, get the customer_id from the order
    $customerId = null;
    $stmt_get_customer = $conn->prepare("SELECT customer_id FROM orders WHERE id = ?");
    $stmt_get_customer->bind_param("i", $orderId);
    $stmt_get_customer->execute();
    $result = $stmt_get_customer->get_result();
    if ($row = $result->fetch_assoc()) {
        $customerId = $row['customer_id'];
    }
    $stmt_get_customer->close();

    if ($customerId === null) {
        throw new Exception("Customer not found for this order.");
    }

    // Update the order status in the database
    $sql = "UPDATE orders SET status = ?, cancel_remark = ? WHERE id = ? AND restaurant_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $newStatus, $cancelRemark, $orderId, $restaurantId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // --- CREATE NOTIFICATION FOR CUSTOMER ---
        $title = "";
        $message = "";

        if ($newStatus == 'preparing') {
            $title = "Order in Progress!";
            $message = "Your order #" . $orderId . " is now being prepared.";
        } elseif ($newStatus == 'delivering') {
            $title = "Your Order is on the Way!";
            $message = "Your order #" . $orderId . " is out for delivery.";
        } elseif ($newStatus == 'cancelled') {
            $title = "Order Cancelled";
            $message = "Unfortunately, your order #" . $orderId . " has been cancelled. Reason: " . $cancelRemark;
        }

        if (!empty($title)) {
            $stmt_notify = $conn->prepare(
                "INSERT INTO customer_notifications (customer_id, order_id, title, message) VALUES (?, ?, ?, ?)"
            );
            $stmt_notify->bind_param("iiss", $customerId, $orderId, $title, $message);
            $stmt_notify->execute();
            $stmt_notify->close();

            // Call the function to send the push notification
            sendPushNotification($customerId, $title, $message, $conn);
        }

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Order status updated successfully.']);
    } else {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Order not found or you do not have permission to update it.']);
    }
    $stmt->close();
} catch (Exception $e) {
    $conn->rollback();
    error_log("Failed to update order: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
}

$conn->close();
