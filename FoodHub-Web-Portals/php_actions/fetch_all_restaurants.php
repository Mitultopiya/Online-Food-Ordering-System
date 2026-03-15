<?php
header('Content-Type: application/json');
ini_set('display_errors', 1); // Temporarily display errors for debugging
error_reporting(E_ALL); // Report all types of errors

require_once '../DB Connection/db_connect.php';

$restaurants = [];
// MODIFIED SQL: Added active_status to SELECT and filtered by active_status = 1
$sql = "SELECT id, restaurant_name, owner_name, email, phone, status, active_status FROM restaurants WHERE active_status = 1 ORDER BY restaurant_name ASC";
if ($result = $conn->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $restaurants[] = $row;
    }
    $result->free();
} else {
    error_log("Error fetching all restaurants: " . $conn->error);
}
$conn->close();
echo json_encode($restaurants);
?>
