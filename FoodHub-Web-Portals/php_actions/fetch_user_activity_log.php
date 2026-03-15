<?php
// File: php_actions/fetch_user_activity_log.php
// Description: Fetches the personal activity log for the currently logged-in super admin.

session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];
$logs = [];

// Fetch the last 20 actions for this user, most recent first.
$sql = "SELECT action_type, action_description, timestamp 
        FROM activity_log 
        WHERE user_id = ? 
        ORDER BY timestamp DESC
        LIMIT 20";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    echo json_encode($logs);
} else {
    echo json_encode(['error' => 'Failed to fetch activity log.']);
}

$stmt->close();
$conn->close();
?>