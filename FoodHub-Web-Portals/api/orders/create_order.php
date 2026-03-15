<?php
// api/orders/create_order.php

require_once '../../DB Connection/db_connect.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);

// --- Validation ---
$required_fields = ['customer_id', 'restaurant_id', 'delivery_address', 'payment_method', 'items'];
foreach ($required_fields as $field) {
    if (!isset($data[$field])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => "Field '{$field}' is required."]);
        exit;
    }
}

if (!is_array($data['items']) || count($data['items']) === 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Order must contain at least one item.']);
    exit;
}

$conn->begin_transaction();

try {
    // --- Step A: Fetch Item Prices ---
    $total_amount = 0;
    $item_ids = array_map(function ($item) {
        return $item['menu_item_id'];
    }, $data['items']);

    if (empty($item_ids)) {
        throw new Exception("No menu items provided.");
    }

    $placeholders = implode(',', array_fill(0, count($item_ids), '?'));
    $types = str_repeat('i', count($item_ids));
    $stmt = $conn->prepare("SELECT id, price FROM menu_items WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$item_ids);
    $stmt->execute();
    $price_result = $stmt->get_result();
    $prices = [];
    while ($row = $price_result->fetch_assoc()) {
        $prices[$row['id']] = $row['price'];
    }
    $stmt->close();

    // --- Step B: Insert into `orders` table ---
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, restaurant_id, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ii", $data['customer_id'], $data['restaurant_id']);
    $stmt->execute();
    $new_order_id = $conn->insert_id;
    $stmt->close();

    // --- Step C: Insert into `order_items` table ---
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price, amount) VALUES (?, ?, ?, ?, ?)");
    foreach ($data['items'] as $item) {
        $menu_item_id = $item['menu_item_id'];
        $quantity = $item['quantity'];
        $price = $prices[$menu_item_id];
        $amount = $price * $quantity;
        $total_amount += $amount;
        $price_as_int = (int)$price;
        $stmt->bind_param("iiidd", $new_order_id, $menu_item_id, $quantity, $price_as_int, $amount);
        $stmt->execute();
    }
    $stmt->close();

    // --- Step D: Insert into `order_delivery_info` table ---
    $stmt = $conn->prepare("INSERT INTO order_delivery_info (order_id, delivery_address) VALUES (?, ?)");
    $stmt->bind_param("is", $new_order_id, $data['delivery_address']);
    $stmt->execute();
    $stmt->close();

    // --- Step E: Insert into `order_payments` table with correct status ---
    $payment_method = $data['payment_method'];
    // *** FIX: Set payment_status based on payment_method ***
    $payment_status = ($payment_method === 'wallet') ? 'paid' : 'unpaid';

    $stmt = $conn->prepare("INSERT INTO order_payments (order_id, amount, payment_method, payment_status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $new_order_id, $total_amount, $payment_method, $payment_status);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    http_response_code(201);
    echo json_encode(['status' => 'success', 'message' => 'Order placed successfully.', 'order_id' => $new_order_id]);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to place order: ' . $e->getMessage()]);
    exit;
}

$conn->close();
