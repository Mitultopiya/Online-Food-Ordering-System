<?php
// Set the content type to application/json for proper JSON response
header('Content-Type: application/json');

// Include the database connection file. 
// The path '../' goes up one level from 'php_actions' to the root folder.
// Then it goes into the 'DB Connection' folder.
require_once '../DB Connection/db_connect.php';

// SQL query to select the single row of settings
$sql = "SELECT brand_name, brand_logo, contact_phone, contact_email, office_address FROM brand_settings WHERE id = 1";

$result = $conn->query($sql);

// Check if the query was successful and if a row was returned
if ($result && $result->num_rows > 0) {
    // Fetch the data as an associative array
    $settings = $result->fetch_assoc();
    
    // Prepend the base path for the logo if it's a relative path
    // This ensures the frontend can find the image correctly from the root
    if ($settings['brand_logo'] && !filter_var($settings['brand_logo'], FILTER_VALIDATE_URL)) {
        // This assumes the path stored in the DB is relative from the root, e.g., "assets/images/logo.png"
        $settings['brand_logo'] = $settings['brand_logo']; 
    }

    // Encode the settings array into a JSON string and output it
    echo json_encode($settings);
} else {
    // If no settings are found or an error occurred, return a JSON error message
    echo json_encode(['error' => 'Brand settings not found.']);
}

// Close the database connection
$conn->close();
?>
