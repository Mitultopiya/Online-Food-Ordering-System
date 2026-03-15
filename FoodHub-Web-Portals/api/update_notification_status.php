<?php
// api/update_notification_status.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['notification_id'], $data['action'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing notification_id or action.']);
    exit;
}

$notification_id = $data['notification_id'];
$action = $data['action'];

try {
    if ($action === 'mark_as_read') {
        $stmt = $conn->prepare("UPDATE customer_notifications SET is_read = 1 WHERE id = ?");
        $stmt->bind_param("i", $notification_id);
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM customer_notifications WHERE id = ?");
        $stmt->bind_param("i", $notification_id);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        exit;
    }

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Notification updated successfully.']);
    } else {
        throw new Exception("Failed to update notification.");
    }
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
