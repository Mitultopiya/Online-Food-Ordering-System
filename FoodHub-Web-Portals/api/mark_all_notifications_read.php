<?php
// api/mark_all_notifications_read.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['customer_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'customer_id is required.']);
    exit;
}

$customer_id = $data['customer_id'];

try {
    $stmt = $conn->prepare("UPDATE customer_notifications SET is_read = 1 WHERE customer_id = ? AND is_read = 0");
    $stmt->bind_param("i", $customer_id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'All notifications marked as read.']);
    } else {
        throw new Exception("Failed to update notifications.");
    }
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
