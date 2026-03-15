<?php
session_start();
require_once('../DB Connection/db_connect.php');

if (!isset($_SESSION['restaurant_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not authorized']);
    exit;
}

try {
    $restaurant_id = $_SESSION['restaurant_id'];
    $role = isset($_GET['role']) ? $_GET['role'] : '';
    $status = isset($_GET['status']) ? $_GET['status'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $conditions = ['restaurant_id = ?'];
    $params = [$restaurant_id];
    $types = 'i';

    if ($role) {
        $conditions[] = 'role = ?';
        $params[] = $role;
        $types .= 's';
    }

    if ($status !== '') {
        $conditions[] = 'status = ?';
        $params[] = intval($status);
        $types .= 'i';
    }

    if ($search) {
        $conditions[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ?)';
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= 'sss';
    }

    $query = "SELECT * FROM restaurants_staffs WHERE " . implode(' AND ', $conditions) . " ORDER BY name ASC";
    $stmt = $conn->prepare($query);

    if (count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $staffs = [];
    while ($row = $result->fetch_assoc()) {
        $staffs[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'phone' => $row['phone'],
            'email' => $row['email'],
            'role' => $row['role'],
            'joining_date' => $row['joining_date'],
            'working_hours' => $row['working_hours'],
            'status' => $row['status']
        ];
    }

    echo json_encode(['success' => true, 'staffs' => $staffs]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
