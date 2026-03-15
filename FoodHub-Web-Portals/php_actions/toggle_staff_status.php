<?php
require_once '../DB Connection/db_connect.php';
session_start();

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not authorized']);
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['activate'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit;
}

$staffId = $_GET['id'];
$activate = $_GET['activate'];
$restaurantId = $_SESSION['restaurant_id'];

try {
    // First verify that this staff belongs to the current restaurant and get current status
    $checkStmt = $conn->prepare("SELECT id, status FROM restaurants_staffs WHERE id = ? AND restaurant_id = ?");
    if (!$checkStmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $checkStmt->bind_param("ii", $staffId, $restaurantId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Staff not found or not authorized']);
        exit;
    }

    // Update the staff status
    $stmt = $conn->prepare("UPDATE restaurants_staffs SET status = ? WHERE id = ? AND restaurant_id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("iii", $activate, $staffId, $restaurantId);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => "Staff member successfully " . ($activate ? "activated" : "deactivated")
        ]);
    } else {
        throw new Exception("Failed to update staff status");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
