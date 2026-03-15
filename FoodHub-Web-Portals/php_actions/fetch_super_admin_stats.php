<?php
// fetch_super_admin_stats.php
header('Content-Type: application/json');
ini_set('display_errors', 1); // Temporarily display errors for debugging
error_reporting(E_ALL); // Report all types of errors

require_once '../DB Connection/db_connect.php'; // Adjust path as per your project structure

$stats = [
    'total_restaurants' => 0,
    'total_customers' => 0,
    'total_orders' => 0,
    'pending_restaurants' => 0,
    'approved_restaurants' => 0, // NEW
    'rejected_restaurants' => 0  // NEW
];

try {
    // Fetch Total Restaurants (only active ones)
    $sql_total_restaurants = "SELECT COUNT(*) AS count FROM restaurants WHERE active_status = 1";
    if ($result = $conn->query($sql_total_restaurants)) {
        $stats['total_restaurants'] = $result->fetch_assoc()['count'];
        $result->free();
    } else {
        error_log("Error fetching total active restaurants: " . $conn->error);
    }

    // Fetch Total Customers (only active ones)
    $sql_total_customers = "SELECT COUNT(*) AS count FROM customers WHERE status = 1";
    if ($result = $conn->query($sql_total_customers)) {
        $stats['total_customers'] = $result->fetch_assoc()['count'];
        $result->free();
    } else {
        error_log("Error fetching total active customers: " . $conn->error);
    }

    // Fetch Total Orders (only from active customers and active restaurants)
    $sql_total_orders = "
        SELECT COUNT(o.id) AS count 
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        JOIN restaurants r ON o.restaurant_id = r.id
        WHERE c.status = 1 AND r.active_status = 1
    ";
    if ($result = $conn->query($sql_total_orders)) {
        $stats['total_orders'] = $result->fetch_assoc()['count'];
        $result->free();
    } else {
        error_log("Error fetching total active orders: " . $conn->error);
    }

    // Fetch Pending Restaurants (only active ones that are pending approval)
    $sql_pending_restaurants = "SELECT COUNT(*) AS count FROM restaurants WHERE status = 0 AND active_status = 1";
    if ($result = $conn->query($sql_pending_restaurants)) {
        $stats['pending_restaurants'] = $result->fetch_assoc()['count'];
        $result->free();
    } else {
        error_log("Error fetching pending active restaurants: " . $conn->error);
    }

    // NEW: Fetch Approved Restaurants (status = 1 and active_status = 1)
    $sql_approved_restaurants = "SELECT COUNT(*) AS count FROM restaurants WHERE status = 1 AND active_status = 1";
    if ($result = $conn->query($sql_approved_restaurants)) {
        $stats['approved_restaurants'] = $result->fetch_assoc()['count'];
        $result->free();
    } else {
        error_log("Error fetching approved active restaurants: " . $conn->error);
    }

    // NEW: Fetch Rejected Restaurants (status = 2 and active_status = 1)
    $sql_rejected_restaurants = "SELECT COUNT(*) AS count FROM restaurants WHERE status = 2 AND active_status = 1";
    if ($result = $conn->query($sql_rejected_restaurants)) {
        $stats['rejected_restaurants'] = $result->fetch_assoc()['count'];
        $result->free();
    } else {
        error_log("Error fetching rejected active restaurants: " . $conn->error);
    }

} catch (Throwable $e) {
    error_log("Server error in fetch_super_admin_stats.php: " . $e->getMessage());
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}

echo json_encode($stats);
exit();
?>
