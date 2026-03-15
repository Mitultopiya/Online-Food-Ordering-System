<?php
header('Content-Type: application/json');
require_once '../DB Connection/db_connect.php';
session_start();

// Debug database connection
if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed: ' . $conn->connect_error
    ]);
    exit;
}

// Debug table structure
try {
    $result = $conn->query("DESCRIBE customers");
    if (!$result) {
        echo json_encode([
            'success' => false,
            'error' => 'customers table not found: ' . $conn->error
        ]);
        exit;
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error checking table structure: ' . $e->getMessage()
    ]);
    exit;
}

// Check if restaurant is logged in
if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['error' => 'Authentication required']);
    exit;
}

$restaurantId = $_SESSION['restaurant_id'];

try {
    // Query to fetch only customers who have orders from this restaurant
    $sql = "
        SELECT 
            c.id AS customer_id,
            c.full_name,
            c.email,
            c.phone,
            c.address,
            COUNT(DISTINCT o.id) as total_orders,
            COALESCE(SUM(op.amount), 0) as total_spent,
            MAX(o.order_date_time) as last_order_date
        FROM customers c
        INNER JOIN orders o ON c.id = o.customer_id
        LEFT JOIN order_payments op ON o.id = op.order_id
        WHERE o.restaurant_id = ?
        GROUP BY c.id, c.full_name, c.email, c.phone, c.address
        ORDER BY 
            CASE WHEN MAX(o.order_date_time) IS NULL THEN 1 ELSE 0 END, 
            MAX(o.order_date_time) DESC, 
            c.full_name ASC
    ";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $restaurantId);
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $customers = [];
            
            while ($row = $result->fetch_assoc()) {
                // Format the date
                $row['last_order_date'] = date('Y-m-d h:i A', strtotime($row['last_order_date']));
                // Format total spent to 2 decimal places
                $row['total_spent'] = number_format($row['total_spent'], 2);
                $customers[] = $row;
            }
            
            echo json_encode([
                'success' => true,
                'customers' => $customers,
                'total_customers' => count($customers)
            ]);
        } else {
            throw new Exception("Failed to execute query");
        }
        
        $stmt->close();
    } else {
        throw new Exception("Failed to prepare query: " . $conn->error);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch customers: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
