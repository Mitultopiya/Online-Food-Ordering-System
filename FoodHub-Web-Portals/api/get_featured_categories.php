<?php
// api/get_featured_categories.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

try {
    // This query fetches distinct category names from active and approved restaurants.
    $query = "
        SELECT DISTINCT c.category_name 
        FROM category c
        JOIN restaurants r ON c.restaurant_id = r.id
        WHERE r.status = 1 AND r.active_status = 1 AND c.status = 1
        ORDER BY c.category_name
    ";

    $result = $conn->query($query);

    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category_name'];
    }

    http_response_code(200);
    echo json_encode(['status' => 'success', 'data' => $categories]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
