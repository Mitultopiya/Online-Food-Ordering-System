
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - FoodHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="css/forgot_password.css">

</head>

<body class="flex justify-center items-center min-h-screen">
    <!-- Toast Notification Container -->
    <div id="toast-container"></div>

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">

        <!-- Step 1: Enter Username -->
        <div id="step1-container" class="form-container">
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">Forgot Password?</h2>
            <p class="text-gray-600 text-center mb-6">Enter your username to get a reset code.</p>
            <div id="step1-error" class="hidden text-red-600 bg-red-100 p-3 rounded-lg mb-4"></div>
            <form id="send-otp-form">
                <div class="relative mb-4">
                    <input type="text" name="username" id="username" placeholder=" " required class="block px-4 py-3 w-full text-base text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:outline-none focus:ring-0 focus:border-orange-600 peer">
                    <label for="username" class="absolute text-base text-gray-500 duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4">Username</label>
                </div>
                <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-lg font-semibold hover:bg-orange-600 transition-colors">Send OTP</button>
            </form>
        </div>

        <!-- Step 2: Enter OTP and New Password -->
        <div id="step2-container" class="form-container hidden opacity-0">
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">Reset Password</h2>
            <p class="text-gray-600 text-center mb-6">An OTP has been sent to your email. Please enter it below.</p>
            <div id="step2-error" class="hidden text-red-600 bg-red-100 p-3 rounded-lg mb-4"></div>
            <form id="reset-password-form">
                <input type="hidden" id="user-email" name="email">
                <div class="relative mb-4">
                    <input type="text" name="otp_code" id="otp_code" placeholder=" " required class="block px-4 py-3 w-full text-base text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:outline-none focus:ring-0 focus:border-orange-600 peer">
                    <label for="otp_code" class="absolute text-base text-gray-500 duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4">6-Digit Code</label>
                </div>
                <div class="relative mb-4">
                    <input type="password" name="new_password" id="new_password" placeholder=" " required class="block px-4 py-3 w-full text-base text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:outline-none focus:ring-0 focus:border-orange-600 peer">
                    <label for="new_password" class="absolute text-base text-gray-500 duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4">New Password</label>
                </div>
                <div class="relative mb-4">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder=" " required class="block px-4 py-3 w-full text-base text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:outline-none focus:ring-0 focus:border-orange-600 peer">
                    <label for="confirm_password" class="absolute text-base text-gray-500 duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4">Confirm New Password</label>
                </div>
                <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-lg font-semibold hover:bg-orange-600 transition-colors">Reset Password</button>
            </form>
        </div>
        <div class="text-center mt-4">
            <a href="login.php" class="text-sm text-orange-600 hover:underline">Back to Login</a>
        </div>
    </div>

    <script src="js/forgot_password.js"></script>
</body>

</html>