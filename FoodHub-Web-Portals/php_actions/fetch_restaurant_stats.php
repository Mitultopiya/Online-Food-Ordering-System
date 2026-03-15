<?php
session_start();
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';

// Security Check: Ensure a restaurant admin is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];
$stats = [
    'total_orders' => 0,
    'pending_orders' => 0,
    'completed_orders' => 0,
    'cancelled_orders' => 0,
    'total_customers' => 0,
    'total_revenue' => 0,
    'total_menus' => 0,
    'total_staff' => 0  // Added total staff count
];

try {
    // --- Get Total Menu Items ---
    $sql_menus = "SELECT COUNT(id) as total_menus FROM menu_items WHERE restaurant_id = ? AND status = 1";
    if ($stmt_menus = $conn->prepare($sql_menus)) {
        $stmt_menus->bind_param("i", $restaurantId);
        $stmt_menus->execute();
        $result_menus = $stmt_menus->get_result();
        $stats['total_menus'] = $result_menus->fetch_assoc()['total_menus'];
        $stmt_menus->close();
    }

    // --- Get Total Staff ---
    $sql_staff = "SELECT COUNT(id) as total_staff FROM restaurants_staffs WHERE restaurant_id = ? AND status = 1";
    if ($stmt_staff = $conn->prepare($sql_staff)) {
        $stmt_staff->bind_param("i", $restaurantId);
        $stmt_staff->execute();
        $result_staff = $stmt_staff->get_result();
        $stats['total_staff'] = $result_staff->fetch_assoc()['total_staff'];
        $stmt_staff->close();
    }

    // --- Get Total Orders ---
    $sql_orders = "SELECT COUNT(id) as total_orders FROM orders WHERE restaurant_id = ?";
    if ($stmt_orders = $conn->prepare($sql_orders)) {
        $stmt_orders->bind_param("i", $restaurantId);
        $stmt_orders->execute();
        $result_orders = $stmt_orders->get_result();
        $stats['total_orders'] = $result_orders->fetch_assoc()['total_orders'];
        $stmt_orders->close();
    }

    // --- Get Pending Orders ---
    $sql_pending = "SELECT COUNT(id) as pending_orders FROM orders WHERE restaurant_id = ? AND status = 'pending'";
    if ($stmt_pending = $conn->prepare($sql_pending)) {
        $stmt_pending->bind_param("i", $restaurantId);
        $stmt_pending->execute();
        $result_pending = $stmt_pending->get_result();
        $stats['pending_orders'] = $result_pending->fetch_assoc()['pending_orders'];
        $stmt_pending->close();
    }

    // --- Get Completed Orders ---
    $sql_completed = "SELECT COUNT(id) as completed_orders FROM orders WHERE restaurant_id = ? AND status = 'completed'";
    if ($stmt_completed = $conn->prepare($sql_completed)) {
        $stmt_completed->bind_param("i", $restaurantId);
        $stmt_completed->execute();
        $result_completed = $stmt_completed->get_result();
        $stats['completed_orders'] = $result_completed->fetch_assoc()['completed_orders'];
        $stmt_completed->close();
    }

    // --- Get Cancelled Orders ---
    $sql_cancelled = "SELECT COUNT(id) as cancelled_orders FROM orders WHERE restaurant_id = ? AND status = 'cancelled'";
    if ($stmt_cancelled = $conn->prepare($sql_cancelled)) {
        $stmt_cancelled->bind_param("i", $restaurantId);
        $stmt_cancelled->execute();
        $result_cancelled = $stmt_cancelled->get_result();
        $stats['cancelled_orders'] = $result_cancelled->fetch_assoc()['cancelled_orders'];
        $stmt_cancelled->close();
    }

    // --- Get Total Customers (unique customers who have placed orders) ---
    $sql_customers = "SELECT COUNT(DISTINCT customer_id) as total_customers 
                     FROM orders 
                     WHERE restaurant_id = ?";
    if ($stmt_customers = $conn->prepare($sql_customers)) {
        $stmt_customers->bind_param("i", $restaurantId);
        $stmt_customers->execute();
        $result_customers = $stmt_customers->get_result();
        $stats['total_customers'] = $result_customers->fetch_assoc()['total_customers'];
        $stmt_customers->close();
    }

    // --- Get Total Revenue (only PAID orders) ---
    $sql_revenue = "SELECT COALESCE(SUM(op.amount), 0) as total_revenue 
                    FROM orders o 
                    LEFT JOIN order_payments op ON o.id = op.order_id 
                    WHERE o.restaurant_id = ? AND op.payment_status = 'paid'";
    if ($stmt_revenue = $conn->prepare($sql_revenue)) {
        $stmt_revenue->bind_param("i", $restaurantId);
        $stmt_revenue->execute();
        $result_revenue = $stmt_revenue->get_result();
        $stats['total_revenue'] = (float)$result_revenue->fetch_assoc()['total_revenue'];
        $stmt_revenue->close();
    }

    // Add status flag for successful execution
    $stats['error'] = false;
    $stats['message'] = 'Statistics fetched successfully';
} catch (Exception $e) {
    $stats['error'] = true;
    $stats['message'] = 'Error fetching statistics: ' . $e->getMessage();
    error_log("Error in fetch_restaurant_stats.php: " . $e->getMessage());
}

$conn->close();
echo json_encode($stats);
