<?php
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php'; // Ensure this path is correct

$customer_id = $_GET['id'] ?? null;
$customer_details = null;

if ($customer_id && filter_var($customer_id, FILTER_VALIDATE_INT)) {
    // *** FIX: Updated SQL query to join tables and calculate totals ***
    $sql = "
        SELECT 
            c.id, 
            c.full_name, 
            c.email, 
            c.phone, 
            c.address, 
            c.status,
            c.joined_on,
            COUNT(DISTINCT o.id) AS total_orders,
            COALESCE(SUM(p.amount), 0) AS total_spent
        FROM customers c
        LEFT JOIN orders o ON c.id = o.customer_id
        LEFT JOIN order_payments p ON o.id = p.order_id
        WHERE c.id = ?
        GROUP BY c.id
    ";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $customer_details = $result->fetch_assoc();

            // Format the joined_on date for better readability
            $date = new DateTime($customer_details['joined_on']);
            $customer_details['joined_on_formatted'] = $date->format('M d, Y');

            // Convert status tinyint to readable string
            $customer_details['status_text'] = ($customer_details['status'] == 1) ? 'Active' : 'Inactive';
        }
        $stmt->close();
    } else {
        error_log("Error preparing customer details statement: " . $conn->error);
    }
} else {
    error_log("Invalid customer ID received.");
}

$conn->close();
echo json_encode($customer_details);
