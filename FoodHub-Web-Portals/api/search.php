<?php
// api/search.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

if (!isset($_GET['query'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Search query is required.']);
    exit;
}

$search_query = '%' . $_GET['query'] . '%';

try {
    // This query searches across item names, category names, and restaurant names
    $stmt = $conn->prepare("
        SELECT 
            mi.*, 
            c.category_name,
            r.restaurant_name
        FROM menu_items mi
        JOIN category c ON mi.category_id = c.category_id
        JOIN restaurants r ON mi.restaurant_id = r.id
        WHERE 
            (mi.name LIKE ? OR c.category_name LIKE ? OR r.restaurant_name LIKE ?)
            AND r.status = 1 AND r.active_status = 1 AND mi.status = 1
    ");
    $stmt->bind_param("sss", $search_query, $search_query, $search_query);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt->close();

    http_response_code(200);
    echo json_encode(['status' => 'success', 'data' => $items]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
