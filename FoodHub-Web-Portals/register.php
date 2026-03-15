<?php
session_start(); 

require_once "DB Connection/db_connect.php";

$brand_name = "FoodHub"; // Default brand name

$settings_sql = "SELECT brand_name FROM brand_settings WHERE id = 1";
$settings_result = $conn->query($settings_sql);

if ($settings_result && $settings_result->num_rows > 0) {
    $settings = $settings_result->fetch_assoc();
    $brand_name = $settings['brand_name'];
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $owner_name = $_POST['owner_name'];
    $restaurant_name = $_POST['restaurant_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $pan_no = $_POST['pan_no'];

    // Basic validation
    if (empty($owner_name) || empty($restaurant_name) || empty($email) || empty($phone) || empty($location) || empty($username) || empty($password) || empty($confirm_password) || empty($pan_no)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $target_file = null;

        if (isset($_FILES['pan_image']) && $_FILES['pan_image']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "uploads/pan_docs/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $filename = basename($_FILES['pan_image']['name']);
            $unique_filename = uniqid() . "_" . $filename;
            $target_file = $target_dir . $unique_filename;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($imageFileType, $allowed_types)) {
                $error = "Only JPG, JPEG, PNG & GIF files are allowed for PAN image.";
            } elseif ($_FILES['pan_image']['size'] > 5000000) {
                $error = "PAN image file is too large (max 5MB).";
            } elseif (!move_uploaded_file($_FILES['pan_image']['tmp_name'], $target_file)) {
                $error = "Failed to upload PAN image. Check directory permissions.";
            }
        } else {
            $error = "Please upload a valid PAN image.";
        }

        if (empty($error)) {
            $conn->begin_transaction();

            try {
                // Check 1: Does the username already exist in the 'users' table?
                $stmt_check_user = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
                $stmt_check_user->bind_param("s", $username);
                $stmt_check_user->execute();
                if ($stmt_check_user->get_result()->num_rows > 0) {
                    throw new Exception("Username already exists.");
                }
                $stmt_check_user->close();

                // Check 2: Does the email already exist in the 'restaurants' table?
                $stmt_check_email = $conn->prepare("SELECT id FROM restaurants WHERE email = ?");
                $stmt_check_email->bind_param("s", $email);
                $stmt_check_email->execute();
                if ($stmt_check_email->get_result()->num_rows > 0) {
                    throw new Exception("Email is already registered with another restaurant.");
                }
                $stmt_check_email->close();

                //Insert into users table
                $role_id = 2; // 2 = Restaurant Admin role_id
                $stmt_user = $conn->prepare("INSERT INTO users (username, password, role_id) VALUES (?, ?, ?)");
                $stmt_user->bind_param("ssi", $username, $hashed_password, $role_id);

                if ($stmt_user->execute()) {
                    $user_id = $stmt_user->insert_id;

                    //Insert into restaurants table
                    $stmt_restaurant = $conn->prepare("INSERT INTO restaurants (user_id, owner_name, restaurant_name, email, phone, location, pan_no, pan_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt_restaurant->bind_param("isssssss", $user_id, $owner_name, $restaurant_name, $email, $phone, $location, $pan_no, $target_file);

                    if ($stmt_restaurant->execute()) {
                        $conn->commit();
                        $success = "Registration successful! Your application is now pending admin approval.";
                    } else {
                        throw new Exception("Failed to insert restaurant details: " . $stmt_restaurant->error);
                    }
                    $stmt_restaurant->close();
                } else {
                    throw new Exception("Failed to insert user details: " . $stmt_user->error);
                }
                $stmt_user->close();

            } catch (Exception $e) {
                $conn->rollback();
                $error = "Registration failed: " . $e->getMessage();
                if ($target_file && file_exists($target_file)) {
                    unlink($target_file);
                }
                error_log("Registration error: " . $e->getMessage());
            }
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Registration - <?php echo htmlspecialchars($brand_name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="css/register.css">
</head>

<body>
    <div class="register-container">
        <!-- ✨ 3. DYNAMIC HEADER ✨ -->
        <h2>Become a <?php echo htmlspecialchars($brand_name); ?> Partner</h2>
        <p class="subtitle">Fill out the form below to start your journey with us.</p>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <?php if ($error): ?>
                    <div class="message-box error-box"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="message-box success-box"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="input-group">
                    <label for="owner_name">Owner's Full Name</label>
                    <input type="text" id="owner_name" name="owner_name" placeholder="e.g., John Doe" required>
                </div>

                <div class="input-group">
                    <label for="restaurant_name">Restaurant Name</label>
                    <input type="text" id="restaurant_name" name="restaurant_name" placeholder="e.g., The Great Eatery"
                        required>
                </div>

                <div class="input-group">
                    <label for="email">Business Email</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="input-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="+977..." required>
                </div>

                <div class="input-group full-width">
                    <label for="location">Full Restaurant Address</label>
                    <textarea id="location" name="location" placeholder="Street, City, Province" required></textarea>
                </div>

                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required>
                </div>

                <div class="input-group">
                    <label for="pan_no">PAN Number</label>
                    <input type="text" id="pan_no" name="pan_no" placeholder="Your business PAN" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Min. 6 characters" required>
                </div>

                <div class="input-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password"
                        placeholder="Re-type your password" required>
                </div>

                <div class="input-group full-width">
                    <label for="pan_image">PAN Card Image</label>
                    <label for="pan_image" class="file-input-wrapper">
                        <div class="file-label">
                            <i data-lucide="upload-cloud"></i>
                            <p><span>Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-500">PNG, JPG, or GIF (MAX. 5MB)</p>
                        </div>
                        <input type="file" id="pan_image" name="pan_image" class="hidden" required>
                        <p id="fileName" class="text-center"></p>
                    </label>
                </div>

                <button type="submit" class="submit-btn">
                    <i data-lucide="send"></i>
                    Submit Application
                </button>

                <div class="login-link">
                    Already have an account? <a href="login.php">Log In</a>
                </div>
            </div>
        </form>
    </div>

    <script src="js/register.js"></script>
</body>

</html>