<?php

session_start();
require_once '../DB Connection/db_connect.php';



$restaurantId = $_SESSION['restaurant_id'];

try {
    // *** FIX: Added "WHERE o.restaurant_id = ?" to filter by the logged-in restaurant ***
    $query = "SELECT 
        o.id,
        (SELECT SUM(oi.amount) FROM order_items oi WHERE oi.order_id = o.id) as total_amount,
        o.order_date_time,
        o.status,
        c.full_name as customer_name
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.id
    WHERE o.restaurant_id = ?
    ORDER BY o.order_date_time DESC
    LIMIT 5";

    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        throw new Exception("Database query preparation failed: " . mysqli_error($conn));
    }

    // Bind the restaurant ID to the query
    mysqli_stmt_bind_param($stmt, "i", $restaurantId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        throw new Exception("Database query failed: " . mysqli_error($conn));
    }

    $orders = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = array(
            'id' => $row['id'],
            'customer' => $row['customer_name'],
            'total' => floatval($row['total_amount']),
            'status' => $row['status'],
            'date' => $row['order_date_time']
        );
    }

    mysqli_stmt_close($stmt);
    echo json_encode($orders);
} catch (Exception $e) {
    echo json_encode(array('error' => $e->getMessage()));
}

mysqli_close($conn);
