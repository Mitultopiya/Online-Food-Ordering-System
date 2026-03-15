<?php
session_start();
include('../DB Connection/db_connect.php');

// Initialize response array
$response = array(
    "success" => false,
    "message" => "",
    "redirect" => ""
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Fetch user details including role_id and role_name
    $sql = "SELECT u.user_id, u.username, u.password, u.role_id, r.role AS role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.username = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $response["message"] = "An internal error occurred during login. Please try again.";
        error_log("Login statement preparation failed: " . $conn->error);
    } else {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $user["password"])) {
                // Check user role based on role_id
                if ($user['role_id'] == 1) { // Super Admin
                    $sa_sql = "SELECT id FROM super_admins WHERE user_id = ?";
                    $sa_stmt = $conn->prepare($sa_sql);
                    $sa_stmt->bind_param("i", $user['user_id']);
                    $sa_stmt->execute();
                    $sa_result = $sa_stmt->get_result();

                    if ($sa_result->num_rows == 1) {
                        $super_admin = $sa_result->fetch_assoc();
                        $_SESSION["user_id"] = $user["user_id"];
                        $_SESSION["super_admin_id"] = $super_admin["id"];
                        $_SESSION["user_role_id"] = $user["role_id"];
                        $_SESSION["user_role_name"] = $user["role_name"];
                        $response["success"] = true;
                        $response["redirect"] = "../super_admin_dashboard.php";
                    } else {
                        $response["message"] = "Super admin profile not found. Please contact support.";
                    }
                    $sa_stmt->close();

                } elseif ($user['role_id'] == 2) { // Restaurant Admin
                    $check_sql = "SELECT status, id FROM restaurants WHERE user_id = ?";
                    $check_stmt = $conn->prepare($check_sql);
                    $check_stmt->bind_param("i", $user["user_id"]);
                    $check_stmt->execute();
                    $check_result = $check_stmt->get_result();

                    if ($check_result->num_rows == 1) {
                        $restaurant = $check_result->fetch_assoc();
                        if ($restaurant["status"] == 1) { // 1 = Approved
                            $_SESSION["user_id"] = $user["user_id"];
                            $_SESSION["restaurant_id"] = $restaurant["id"];
                            $_SESSION["user_role_id"] = $user["role_id"];
                            $_SESSION["user_role_name"] = $user["role_name"];
                            $response["success"] = true;
                            $response["redirect"] = "../dashboard.php";
                        } else {
                            $response["message"] = "Your restaurant account is not approved yet or is inactive.";
                        }
                    } else {
                        $response["message"] = "Restaurant details not found for this admin account. Please contact support.";
                    }
                    $check_stmt->close();

                } elseif ($user['role_id'] == 3) { // Customer
                    $response["message"] = "Unable to login.";
                } else {
                    $response["message"] = "Your account has an unassigned or invalid role. Please contact support.";
                }
            } else {
                $response["message"] = "Invalid password.";
            }
        } else {
            $response["message"] = "Username not found.";
        }
        $stmt->close();
    }
}

// Close the database connection
$conn->close();

// Send JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
