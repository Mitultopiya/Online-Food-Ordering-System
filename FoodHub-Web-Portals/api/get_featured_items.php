<?php
// api/get_featured_items.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

try {
    // This query fetches up to 10 random menu items from active and approved restaurants.
    $query = "
        SELECT mi.* FROM menu_items mi
        JOIN restaurants r ON mi.restaurant_id = r.id
        WHERE r.status = 1 AND r.active_status = 1 AND mi.status = 1
        ORDER BY RAND() 
        LIMIT 10
    ";

    $result = $conn->query($query);

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    http_response_code(200);
    echo json_encode(['status' => 'success', 'data' => $items]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
