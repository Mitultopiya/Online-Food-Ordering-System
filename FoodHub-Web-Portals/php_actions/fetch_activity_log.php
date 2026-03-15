<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check: Ensure a super admin is logged in
if (!isset($_SESSION['super_admin_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

try {
    // Fetch the last 20 activity logs, ordered by the most recent first
    $sql = "SELECT action_type, action_description, timestamp 
            FROM activity_log 
            ORDER BY timestamp DESC 
            LIMIT 20";

    $result = $conn->query($sql);

    $logs = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
    }

    echo json_encode($logs);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
