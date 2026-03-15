<?php
// api/orders/invoice_notification.php

require_once '../../DB Connection/db_connect.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;

// --- FUNCTION TO SEND PUSH NOTIFICATION ---
function sendPushNotification($customerId, $title, $message, $conn) {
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
                $notification = Notification::create($title, $message);
                $androidConfig = AndroidConfig::fromArray([
                    'priority' => 'high',
                    'notification' => ['channel_id' => 'order_updates'],
                ]);
                $message = CloudMessage::withTarget('token', $token)
                    ->withNotification($notification)
                    ->withAndroidConfig($androidConfig);
                $messaging->send($message);
            }
        }
        $stmt->close();
    } catch (\Exception $e) {
        error_log('FCM Error: ' . $e->getMessage());
    }
}

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['customer_id'], $data['order_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit;
}

$customerId = $data['customer_id'];
$orderId = $data['order_id'];

try {
    $title = "Invoice Downloaded";
    $message = "The invoice for your order #" . $orderId . " has been saved to your device.";

    // The in-app notification creation has been removed from this script.
    
    sendPushNotification($customerId, $title, $message, $conn);

    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Push notification sent.']);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
