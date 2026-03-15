<?php
session_start(); // Start the session to access session variables

header('Content-Type: application/json'); // Specify that the response is JSON
require_once '../DB Connection/db_connect.php'; // Adjust path as necessary

// --- Security Check: Ensure a restaurant admin is logged in ---
if (!isset($_SESSION['restaurant_id'])) {
    // If the session variable is not set, the user is not logged in or is not a restaurant admin
    echo json_encode(['error' => 'Authentication required. Please log in.']);
    exit;
}

$menuItems = []; // Initialize an empty array to hold menu items

// Get the restaurant_id from the logged-in user's session
$restaurantId = $_SESSION['restaurant_id'];

// --- Updated SQL Query ---
// 1. Joins with the 'category' table to get the category name.
// 2. Filters by the restaurant_id from the session.
// 3. Ensures that both the menu item (mi.status) and its category (c.status) are active (status = 1).
$sql = "SELECT 
            mi.id, 
            mi.name, 
            mi.description, 
            mi.price, 
            mi.img, 
            mi.is_available, 
            c.category_name
        FROM 
            menu_items mi
        JOIN 
            category c ON mi.category_id = c.category_id
        WHERE 
            mi.restaurant_id = ? 
            AND mi.status = 1 
            AND c.status = 1";

if ($stmt = $conn->prepare($sql)) {
    // Bind the restaurant ID from the session as a parameter
    $stmt->bind_param("i", $restaurantId); // 'i' for integer type

    // Execute the prepared statement
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch each row and format it for the frontend
        while ($row = $result->fetch_assoc()) {
            // Map category_name to 'category' for consistency with the frontend structure
            $row['category'] = $row['category_name'];
            // Convert the 'is_available' boolean (0 or 1) to a readable string status
            $row['status'] = $row['is_available'] ? 'Available' : 'Unavailable';
            $menuItems[] = $row;
        }
    }
    // No 'else' needed here, if no rows are found, an empty array is correctly returned.

    $stmt->close();
} else {
    // Handle cases where the SQL statement preparation fails
    error_log("Failed to prepare statement: " . $conn->error);
    echo json_encode(['error' => 'A database error occurred.']);
    exit;
}

$conn->close();

// Encode the final array as a JSON string and output it
echo json_encode($menuItems);
?>