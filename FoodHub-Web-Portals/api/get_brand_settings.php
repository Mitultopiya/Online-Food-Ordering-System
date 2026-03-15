<?php
// api/get_brand_settings.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

try {
    // The brand_settings table has a fixed ID of 1
    $stmt = $conn->prepare("SELECT brand_name, brand_logo, contact_phone, contact_email, office_address FROM brand_settings WHERE id = 1");
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $brand_settings = $result->fetch_assoc();
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $brand_settings]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Brand settings not found.']);
    }
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
