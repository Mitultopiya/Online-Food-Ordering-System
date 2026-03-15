<?php
// api/get_customer_notifications.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

if (!isset($_GET['customer_id']) || !is_numeric($_GET['customer_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'A valid customer_id is required.']);
    exit;
}

$customer_id = $_GET['customer_id'];

try {
    // This query fetches all notifications for a specific customer, newest first.
    $stmt = $conn->prepare(
        "SELECT id, order_id, title, message, is_read, created_at 
         FROM customer_notifications 
         WHERE customer_id = ? 
         ORDER BY created_at DESC"
    );
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    $stmt->close();

    http_response_code(200);
    echo json_encode(['status' => 'success', 'data' => $notifications]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
