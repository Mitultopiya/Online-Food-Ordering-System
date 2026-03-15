<?php
header('Content-Type: application/json');
require_once '../../DB Connection/db_connect.php';

$headers = apache_request_headers();
$authHeader = $headers['Authorization'] ?? '';
$token = str_replace('Bearer ', '', $authHeader);

if (!$token) {
    echo json_encode(["success" => false, "message" => "No token provided"]);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET api_token = NULL, token_expires_at = NULL WHERE api_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();

echo json_encode(["success" => true, "message" => "Logged out"]);
