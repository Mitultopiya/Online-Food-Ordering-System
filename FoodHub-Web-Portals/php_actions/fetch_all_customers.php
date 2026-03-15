


<?php
// Set the content type to JSON
header('Content-Type: application/json');

// --- Enable error reporting for debugging (REMOVE IN PRODUCTION) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- End Debugging Settings ---

// Log execution start
error_log("--- fetch_all_customers.php execution start ---");

// Include your database connection file
// IMPORTANT: Confirm this path is correct.
// If your 'fetch_all_customers.php' is in 'your_project/php_actions/'
// and 'db_connect.php' is in 'your_project/DB Connection/',
// then '../DB Connection/db_connect.php' is correct.
require_once '../DB Connection/db_connect.php'; // Adjust path as necessary

$customers = []; // Initialize an empty array to hold customers

// Prepare a SQL statement to fetch all active customers
// Based on your SQL dump, customers table has 'status' tinyint(4) DEFAULT 1
$sql = "SELECT id, full_name, email, phone FROM customers WHERE status = 1 ORDER BY full_name ASC";

if ($result = $conn->query($sql)) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }
        error_log("Customers fetched successfully. Count: " . count($customers));
    } else {
        error_log("No active customers found in the database.");
    }
    $result->free(); // Free result set
} else {
    // Log error if query fails
    error_log("Failed to execute SQL query in fetch_all_customers.php: " . $conn->error);
    // Send a JSON error response to the client
    echo json_encode(['error' => 'Database query failed to fetch customers.']);
    exit; // Stop script execution
}

$conn->close();

// Log the final JSON response
error_log("Final JSON response: " . json_encode($customers));
error_log("--- fetch_all_customers.php execution end ---");

echo json_encode($customers); // Encode the array as a JSON string and output it
?>