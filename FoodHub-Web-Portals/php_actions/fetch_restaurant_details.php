<?php
// fetch_restaurant_details.php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DB Connection/db_connect.php';

$response = ['error' => true, 'message' => 'Invalid restaurant ID provided.'];
$restaurant_id = $_GET['id'] ?? null;

if ($restaurant_id && filter_var($restaurant_id, FILTER_VALIDATE_INT)) {
    try {
        // This SQL now correctly fetches all necessary details for a single restaurant
        $sql = "SELECT id, owner_name, restaurant_name, email, phone, location, pan_no, pan_image, status, created_at, active_status FROM restaurants WHERE id = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $restaurant_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $restaurant = $result->fetch_assoc();

                // Add human-readable status text for the modal display
                switch ($restaurant['status']) {
                    case 0: $restaurant['status_text'] = 'Pending'; break;
                    case 1: $restaurant['status_text'] = 'Approved'; break;
                    case 2: $restaurant['status_text'] = 'Rejected'; break;
                    default: $restaurant['status_text'] = 'Unknown';
                }
                
                $restaurant['active_status_text'] = ($restaurant['active_status'] == 1) ? 'Active' : 'Inactive';
                $restaurant['created_at'] = date("F j, Y, g:i a", strtotime($restaurant['created_at']));

                echo json_encode($restaurant);
                exit();
            } else {
                $response['message'] = 'Restaurant not found.';
            }
            $stmt->close();
        } else {
            $response['message'] = 'Database error: Failed to prepare statement.';
            error_log("Prepare statement failed in fetch_restaurant_details.php: " . $conn->error);
        }
    } catch (Throwable $e) {
        $response['message'] = 'Server Error: ' . $e->getMessage();
        error_log("Server error in fetch_restaurant_details.php: " . $e->getMessage());
    }
}

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

echo json_encode($response);
exit();
?>