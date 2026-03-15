<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check: Ensure a restaurant admin is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];
$categories = [];

// SQL to fetch active categories for the specific restaurant
$sql = "SELECT category_id, category_name FROM category WHERE restaurant_id = ? AND status = 1 ORDER BY category_name ASC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $restaurantId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    $stmt->close();
} else {
    echo json_encode(['error' => 'Database query failed.']);
    exit;
}

$conn->close();
echo json_encode($categories);
?>