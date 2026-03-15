<?php
// api/get_items_by_category.php

require_once '../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');

if (!isset($_GET['category_name'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Category name is required.']);
    exit;
}

$category_name = $_GET['category_name'];

try {
    $stmt = $conn->prepare("
        SELECT mi.* FROM menu_items mi
        JOIN category c ON mi.category_id = c.category_id
        JOIN restaurants r ON mi.restaurant_id = r.id
        WHERE c.category_name = ? AND r.status = 1 AND r.active_status = 1 AND mi.status = 1
    ");
    $stmt->bind_param("s", $category_name);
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
?>
