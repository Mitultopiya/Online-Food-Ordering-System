<?php
// File: php_actions/fetch_super_admins.php
// Description: Fetches a list of all *active* super admins from the database.
// It joins the 'super_admins' and 'users' tables to retrieve comprehensive details.

header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

$admins = [];

// SQL query to select all necessary fields for active super admins.
// It joins super_admins (sa) with users (u) on their user_id.
// The WHERE clause ensures only admins with status = 1 (Active) are fetched.
// ** UPDATED to include the profile_img column **
$sql = "SELECT sa.id, sa.full_name, sa.email, sa.profile_img, sa.status, u.username, sa.user_id 
        FROM super_admins sa 
        JOIN users u ON sa.user_id = u.user_id
        WHERE sa.status = 1";

$result = $conn->query($sql);

if ($result) {
    // Loop through the query results and add each admin to the array
    while ($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }
    // Encode the array of admins into JSON and send it as the response
    echo json_encode($admins);
} else {
    // If the query fails, return a JSON error message
    echo json_encode(['error' => 'Failed to fetch admins from the database.']);
}

// Close the database connection
$conn->close();
?>