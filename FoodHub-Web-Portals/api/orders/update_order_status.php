<?php
// api/orders/update_order_status.php

require_once '../../DB Connection/db_connect.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;

// --- FUNCTION TO SEND PUSH NOTIFICATION (UPDATED) ---
function sendPushNotification($customerId, $title, $message, $conn)
{
    $serviceAccount = __DIR__ . '/../../config/firebase_credentials.json';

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
                // *** FIX: Send a data payload instead of a notification payload ***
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

// ... (The rest of the script is the same as before) ...

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['order_id'], $data['status'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing order_id or status.']);
    exit;
}

$order_id = $data['order_id'];
$status = $data['status'];
$remark = isset($data['remark']) ? $data['remark'] : null;
$valid_statuses = ['completed', 'cancelled'];

if (!in_array($status, $valid_statuses)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid status provided.']);
    exit;
}

$conn->begin_transaction();

try {
    $customerId = null;
    $stmt_get_customer = $conn->prepare("SELECT customer_id FROM orders WHERE id = ?");
    $stmt_get_customer->bind_param("i", $order_id);
    $stmt_get_customer->execute();
    $result = $stmt_get_customer->get_result();
    if ($row = $result->fetch_assoc()) {
        $customerId = $row['customer_id'];
    }
    $stmt_get_customer->close();

    if ($customerId === null) {
        throw new Exception("Customer not found for this order.");
    }

    if ($status === 'cancelled' && $remark !== null) {
        $stmt = $conn->prepare("UPDATE orders SET status = ?, cancel_remark = ? WHERE id = ?");
        $stmt->bind_param("ssi", $status, $remark, $order_id);
    } else {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
    }
    $stmt->execute();
    $stmt->close();

    if ($status === 'completed') {
        $stmt_payment = $conn->prepare("UPDATE order_payments SET payment_status = 'paid' WHERE order_id = ?");
        $stmt_payment->bind_param("i", $order_id);
        $stmt_payment->execute();
        $stmt_payment->close();
    }

    $title = "";
    $message = "";

    if ($status == 'completed') {
        $title = "Order Delivered!";
        $message = "You have marked order #" . $order_id . " as delivered.";
    } elseif ($status == 'cancelled') {
        $title = "Order Cancelled";
        $message = "You have cancelled your order #" . $order_id . ".";
    }

    if (!empty($title)) {
        $stmt_notify = $conn->prepare(
            "INSERT INTO customer_notifications (customer_id, order_id, title, message) VALUES (?, ?, ?, ?)"
        );
        $stmt_notify->bind_param("iiss", $customerId, $order_id, $title, $message);
        $stmt_notify->execute();
        $stmt_notify->close();

        sendPushNotification($customerId, $title, $message, $conn);
    }

    $conn->commit();

    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Order status updated successfully.']);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
