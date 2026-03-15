<?php
// api/save_fcm_token.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['customer_id'], $data['token'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'customer_id and token are required.']);
    exit;
}

$customer_id = $data['customer_id'];
$token = $data['token'];

try {
    // Use INSERT ... ON DUPLICATE KEY UPDATE to either insert a new token or update an existing one
    $stmt = $conn->prepare("
        INSERT INTO fcm_tokens (customer_id, token) 
        VALUES (?, ?) 
        ON DUPLICATE KEY UPDATE token = ?
    ");
    $stmt->bind_param("iss", $customer_id, $token, $token);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Token saved successfully.']);
    } else {
        throw new Exception("Failed to save token.");
    }
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
