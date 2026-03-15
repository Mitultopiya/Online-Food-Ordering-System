<?php
// fetch_new_restaurant_notifications.php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DB Connection/db_connect.php'; // Adjust path as per your project structure

$notifications = [];

try {
    // Fetch restaurants that are 'Pending' (status = 0) AND 'Active' (active_status = 1)
    // We also select created_at to show a timestamp in the notification.
    $sql = "SELECT id, restaurant_name, created_at FROM restaurants WHERE status = 0 AND active_status = 1 ORDER BY created_at DESC";
    
    if ($result = $conn->query($sql)) {
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
        $result->free();
    } else {
        error_log("Error fetching new restaurant notifications: " . $conn->error);
        echo json_encode(['error' => true, 'message' => 'Database error fetching notifications.']);
        exit();
    }
} catch (Throwable $e) {
    error_log("Server error in fetch_new_restaurant_notifications.php: " . $e->getMessage());
    echo json_encode(['error' => true, 'message' => 'Server error.']);
    exit();
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}

echo json_encode($notifications);
exit();
?>
