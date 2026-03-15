<?php
session_start();
include('DB Connection/db_connect.php');

$brand_name = "FoodHub"; // Default brand name
$brand_logo = null;     // Default logo is null 

$settings_sql = "SELECT brand_name, brand_logo FROM brand_settings WHERE id = 1";
$settings_result = $conn->query($settings_sql);

if ($settings_result && $settings_result->num_rows > 0) {
    $settings = $settings_result->fetch_assoc();
    $brand_name = $settings['brand_name'];
    
    if (!empty($settings['brand_logo'])) {
        $brand_logo = $settings['brand_logo'];
    }
}

$error = "";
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
        error_log("Login statement preparation failed: " . $conn->error);
        $error = "An internal error occurred during login. Please try again.";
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
                        $sa_stmt->close();
                        header("Location: super_admin_dashboard.php");
                        exit();
                    } else {
                        $error = "Super admin profile not found. Please contact support.";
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
                            header("Location: dashboard.php");
                            exit();
                        } else {
                            $error = "Your restaurant account is not approved yet or is inactive.";
                        }
                    } else {
                        $error = "Restaurant details not found for this admin account. Please contact support.";
                    }
                    $check_stmt->close();
                } elseif ($user['role_id'] == 3) { // Customer
                    $error = "Unable to login.";
                } else {
                    $error = "Your account has an unassigned or invalid role. Please contact support.";
                }
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Username not found.";
        }
        $stmt->close();
    }
}
// Close the main database connection after all operations are complete
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo htmlspecialchars($brand_name); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="css/login.css">
</head>

<body class="flex justify-center items-center min-h-screen p-6">
    <div class="login-container flex rounded-2xl overflow-hidden w-full max-w-4xl min-h-[550px]">
        <!-- Left Section: Image/Branding -->
        <div class="login-image-section hidden md:flex flex-1 items-center justify-center p-8">
            <div class="text-center text-white">
                <?php if ($brand_logo): ?>
                    <img src="<?php echo htmlspecialchars($brand_logo); ?>" alt="<?php echo htmlspecialchars($brand_name); ?> Logo" class="brand-logo-img mx-auto">
                <?php else: ?>
                    <i data-lucide="utensils" class="w-20 h-20 mx-auto mb-4"></i>
                <?php endif; ?>
                <h1 class="text-5xl font-extrabold tracking-tight"><?php echo htmlspecialchars($brand_name); ?></h1>
                <p class="mt-4 text-lg font-medium text-indigo-100">Your ultimate food ordering partner.</p>
            </div>
        </div>

        <!-- Right Section: Login Form -->
        <div class="flex-1 p-10 flex flex-col justify-center items-center">
            <div class="w-full max-w-sm">
                <h2 class="text-4xl font-bold text-gray-800 mb-2 text-center">Login</h2>
                <p class="text-gray-600 mb-8 text-center">Access your web portal</p>

                <form method="POST" class="space-y-5">
                    <?php if (!empty($error)): ?>
                        <div id="error-message" class="error-message flex items-center p-3 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
                            <i data-lucide="alert-triangle" class="w-5 h-5 mr-3"></i>
                            <div>
                                <span class="font-medium">Login failed!</span> <?php echo htmlspecialchars($error); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="input-group relative">
                        <input type="text" name="username" id="username" placeholder=" " required class="block pl-12 pr-4 py-3 w-full text-base text-gray-900 bg-gray-50 rounded-lg border border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-orange-600 peer">
                        <label for="username" class="floating-label absolute text-base text-gray-500 duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-12 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4">Username</label>
                        <div class="icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i data-lucide="user"></i>
                        </div>
                    </div>

                    <div class="input-group relative">
                        <input type="password" name="password" id="password" placeholder=" " required class="block pl-12 pr-10 py-3 w-full text-base text-gray-900 bg-gray-50 rounded-lg border border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-orange-600 peer">
                        <label for="password" class="floating-label absolute text-base text-gray-500 duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-12 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4">Password</label>
                        <div class="icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i data-lucide="lock"></i>
                        </div>
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>

                    <div class="flex justify-end items-center w-full">
                        <a href="forgot_password.php" class="forgot-password text-sm font-medium hover:underline">Forgot password?</a>
                    </div>

                    <button type="submit" class="submit-button w-full py-3 font-semibold text-white rounded-lg uppercase tracking-wider">Login</button>

                    <div class="register-text mt-6 text-center text-sm text-gray-600">
                        New to FoodHub? <a href="register.php" class="font-semibold hover:underline">Register your restaurant</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/login.js"></script>
</body>

</html>