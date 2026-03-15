<?php
session_start(); // Start or resume the session

if (!isset($_SESSION['super_admin_id']) || $_SESSION['user_role_id'] != 1) {
    // If not logged in or not a super admin, redirect to the login page
    header("Location: login.php");
    exit(); // Stop the script from running further
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - FoodHub</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/super_admin_dashboard.css">
    <!-- Lucide Icons CDN (for icons like Home, ShoppingCart, etc.) -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100">
    <!-- Main Flex Container: Ensures the whole layout takes at least the screen height -->
    <div class="flex flex-col lg:flex-row min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="sidebar fixed inset-y-0 left-0 w-64 bg-gray-900 text-white p-6 z-40 -translate-x-full lg:translate-x-0 lg:fixed lg:h-full lg:rounded-tr-lg lg:rounded-br-lg">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-2xl font-bold text-indigo-400">Super Admin</h2>
                <button id="close-sidebar" class="lg:hidden text-gray-400 hover:text-white focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-x">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
            <nav>
                <ul>
                    <li class="mb-4">
                        <button
                            class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 bg-indigo-700 text-white shadow-md"
                            data-section="dashboard">
                            <i data-lucide="home" class="mr-3"></i>
                            Dashboard
                        </button>
                    </li>
                    <li class="mb-4">
                        <button
                            class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white"
                            data-section="customers">
                            <i data-lucide="users" class="mr-3"></i>
                            Customers
                        </button>
                    </li>
                    <li class="mb-4">
                        <button
                            class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white"
                            data-section="restaurants">
                            <i data-lucide="building-2" class="mr-3"></i>
                            Restaurants
                        </button>
                    </li>
                    <li class="mb-4">
                        <button
                            class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white"
                            data-section="admins">
                            <i data-lucide="shield-check" class="mr-3"></i>
                            Admins
                        </button>
                    </li>
                    <li class="mb-4">
                        <button
                            class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white"
                            data-section="settings">
                            <i data-lucide="settings" class="mr-3"></i>
                            Settings
                        </button>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area: Added lg:ml-64 to offset for the fixed sidebar on large screens -->
        <div class="flex-1 flex flex-col min-h-screen lg:ml-64">
            <!-- Header -->
            <header
                class="bg-white shadow-md p-4 flex items-center justify-between lg:justify-end sticky top-0 z-30 rounded-bl-lg rounded-br-lg relative">
                <button id="open-sidebar" class="lg:hidden text-gray-700 hover:text-gray-900 focus:outline-none">
                    <i data-lucide="menu" class="w-7 h-7"></i>
                </button>
                <div class="flex items-center lg:absolute lg:left-4">
                    <!-- Dynamic FoodHub Logo and Text -->
                    <img id="headerBrandLogo" src="https://placehold.co/32x32/E2E8F0/4A5568?text=FD" alt="Brand Logo"
                        class="w-8 h-8 mr-2 rounded-md object-cover">
                    <span id="headerBrandName" class="text-2xl font-bold text-gray-800">FoodHub</span>
                </div>

                <div class="flex items-center space-x-4">

                    <span class="text-gray-700 font-medium hidden sm:block">Hi, Super Admin!</span>

                    <!-- Notification Icon and Dropdown -->
                    <div class="relative inline-block text-left">
                        <button id="notification-button"
                            class="relative flex items-center justify-center w-10 h-10 bg-gray-200 rounded-full text-gray-700
                                        cursor-pointer transition-all duration-200 ease-in-out hover:bg-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-75">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            <span id="notification-badge"
                                class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full hidden">0</span>
                        </button>
                        <div id="notification-dropdown-menu"
                            class="dropdown-menu absolute right-0 mt-2 w-72 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden opacity-0 dropdown-transition">
                            <div class="py-1" role="menu" aria-orientation="vertical"
                                aria-labelledby="notification-button">
                                <div class="px-4 py-2 text-sm font-semibold text-gray-800 border-b border-gray-200">
                                    Notifications</div>
                                <div id="notification-list" class="max-h-60 overflow-y-auto divide-y divide-gray-200">
                                    <!-- Notifications will be populated here -->
                                    <div class="px-4 py-2 text-sm text-gray-500">No new notifications.</div>
                                </div>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-indigo-600 hover:bg-gray-100 transition-colors duration-150 border-t border-gray-200 text-center"
                                    role="menuitem">View All</a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Icon and Dropdown Container -->
                    <div class="relative inline-block text-left">
                        <button id="profile-menu-button"
                            class="flex items-center justify-center w-10 h-10 bg-indigo-500 rounded-full text-white font-bold text-lg
                                        cursor-pointer transition-all duration-200 ease-in-out hover:bg-indigo-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-75">
                            <img id="header-profile-image" src="" alt="Profile"
                                class="w-full h-full rounded-full object-cover">
                            <!--<i data-lucide="user" class="w-6 h-6"></i>-->
                        </button>

                        <!-- Profile Dropdown Menu -->
                        <div id="profile-dropdown-menu"
                            class="dropdown-menu absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden opacity-0 dropdown-transition">
                            <div class="py-1" role="menu" aria-orientation="vertical"
                                aria-labelledby="profile-menu-button">
                                <button id="my-profile-button"
                                    class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150 rounded-md mx-2 my-1"
                                    role="menuitem">
                                    <i data-lucide="user-circle" class="w-5 h-5 mr-3"></i>
                                    My Profile
                                </button>
                                <button id="logout-button"
                                    class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors duration-150 rounded-md mx-2 my-1"
                                    role="menuitem">
                                    <i data-lucide="log-out" class="w-5 h-5 mr-3"></i>
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area for different sections -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Dashboard Content -->
                <div id="dashboard-content" class="content-section">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Overview</h2>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                        <!-- Total Restaurants Card -->
                        <div id="totalRestaurantsCard"
                            class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-indigo-600 text-white
                                        cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="building-2" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Restaurants</div>
                                <div id="total-restaurants-stat" class="text-3xl font-bold mt-1">0</div>
                            </div>
                        </div>

                        <!-- Total Customers Card -->
                        <div id="totalCustomersCard"
                            class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-green-600 text-white
                                        cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="users" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Customers</div>
                                <div id="total-customers-stat" class="text-3xl font-bold mt-1">0</div>
                            </div>
                        </div>

                        <!-- Total Orders Card -->
                        <div
                            class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-blue-600 text-white
                                        cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="clipboard-list" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Orders</div>
                                <div id="total-orders-stat" class="text-3xl font-bold mt-1">0</div>
                            </div>
                        </div>

                        <!-- Pending Restaurants Card -->
                        <div id="pendingRestaurantsCard"
                            class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-yellow-500 text-white
                                        cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="hourglass" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Pending Restaurants</div>
                                <div id="pending-restaurants-stat" class="text-3xl font-bold mt-1">0</div>
                            </div>
                        </div>

                        <!-- Approved Restaurants Card -->
                        <div id="approvedRestaurantsCard"
                            class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-green-500 text-white
                                        cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="check-circle" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Approved Restaurants</div>
                                <div id="approved-restaurants-stat" class="text-3xl font-bold mt-1">0</div>
                            </div>
                        </div>

                        <!-- Rejected Restaurants Card -->
                        <div id="rejectedRestaurantsCard"
                            class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-red-500 text-white
                                        cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="x-circle" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Rejected Restaurants</div>
                                <div id="rejected-restaurants-stat" class="text-3xl font-bold mt-1">0</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-6">Recent Activities</h3>
                        <div id="dashboard-activity-log" class="space-y-4">
                            <!-- Activity log will be populated here -->
                            <p class="text-gray-500">Loading recent activities...</p>
                        </div>
                    </div>
                </div>

                <!-- Customers Management Content -->

                <div id="customers-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Customer Management</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="relative mb-4">
                            <input type="text" id="customerSearchInput" placeholder="Search customers..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr
                                        class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 rounded-tl-lg">ID</th>
                                        <th class="px-5 py-3">Full Name</th>
                                        <th class="px-5 py-3">Email</th>
                                        <th class="px-5 py-3">Phone</th>
                                        <th class="px-5 py-3 rounded-tr-lg">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="customers-table-body">
                                    <!-- Customer data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Restaurants Management Content -->

                <div id="restaurants-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Restaurant Management</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div
                            class="flex flex-col sm:flex-row justify-between items-center mb-4 space-y-3 sm:space-y-0 sm:space-x-4">
                            <div class="relative w-full sm:w-1/2">
                                <input type="text" id="restaurantSearchInput" placeholder="Search restaurants..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                                </div>
                            </div>
                            <div class="w-full sm:w-auto">
                                <select id="restaurantStatusFilter"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 px-3 py-2">
                                    <option value="all">All Statuses</option>
                                    <option value="1">Approved</option>
                                    <option value="0">Pending</option>
                                    <option value="2">Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr
                                        class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 rounded-tl-lg">ID</th>
                                        <th class="px-5 py-3">Restaurant Name</th>
                                        <th class="px-5 py-3">Owner Name</th>
                                        <th class="px-5 py-3">Email</th>
                                        <th class="px-5 py-3">Status</th>
                                        <th class="px-5 py-3 rounded-tr-lg">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="restaurants-table-body">
                                    <!-- Restaurant data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Admins Management Content -->

                <div id="admins-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Admin Management</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr
                                        class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 rounded-tl-lg">ID</th>
                                        <th class="px-5 py-3">Full Name</th>
                                        <th class="px-5 py-3">Username</th>
                                        <th class="px-5 py-3">Email</th>
                                        <th class="px-5 py-3">Status</th>
                                        <th class="px-5 py-3 rounded-tr-lg">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="admins-table-body">
                                    <!-- Placeholder Data -->
                                    <!-- Admin data will be populated by JavaScript -->
                                    <!-- Admin data will be populated dynamically later -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <!-- My Profile Content -->
                <div id="my-profile-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">My Profile</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        <!-- Left Column: Profile Info & Password -->
                        <div class="lg:col-span-2 space-y-8">
                            <!-- Personal Information Card -->
                            <div class="bg-white rounded-xl shadow-lg p-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Personal Information
                                </h3>

                                <form id="profile-info-form" class="space-y-4">
                                    <div class="flex items-center space-x-4">
                                        <img id="profileImagePreview"
                                            src="https://placehold.co/100x100/E2E8F0/4A5568?text=Me" alt="My Profile"
                                            class="w-24 h-24 rounded-full object-cover bg-gray-200">
                                        <div id="profileImageUploadContainer" class="hidden">
                                            <label for="profileImageInput"
                                                class="cursor-pointer bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                <span>Change Photo</span>
                                                <input id="profileImageInput" name="profile_img" type="file"
                                                    class="sr-only">
                                            </label>
                                            <p class="text-xs text-gray-500 mt-2">PNG, JPG, GIF up to 5MB.</p>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="profileFullName"
                                            class="block text-sm font-medium text-gray-700">Full Name</label>
                                        <input type="text" id="profileFullName" name="full_name" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100"
                                            disabled>
                                    </div>
                                    <div>
                                        <label for="profileEmail" class="block text-sm font-medium text-gray-700">Email
                                            Address</label>
                                        <input type="email" id="profileEmail" name="email" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100"
                                            disabled>
                                    </div>
                                    <div>
                                        <label for="profileUsername"
                                            class="block text-sm font-medium text-gray-700">Username</label>
                                        <input type="text" id="profileUsername" name="username" disabled
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 bg-gray-100">
                                    </div>
                                    <div id="profile-info-buttons" class="flex justify-end space-x-3 pt-2">
                                        <button type="button" id="editProfileInfoBtn"
                                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</button>
                                        <button type="button" id="saveProfileInfoBtn"
                                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 hidden">Save
                                            Changes</button>
                                        <button type="button" id="cancelProfileInfoBtn"
                                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 hidden">Cancel</button>
                                    </div>
                                </form>

                            </div>

                            <!-- Change Password Card -->
                            <div class="bg-white rounded-xl shadow-lg p-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Change Password</h3>
                                <form id="change-password-form" class="space-y-4">
                                    <div>
                                        <label for="currentPassword"
                                            class="block text-sm font-medium text-gray-700">Current Password</label>
                                        <div class="relative">
                                            <input type="password" id="currentPassword" name="current_password" required
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 pr-10">
                                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                                <i data-lucide="eye" class="h-5 w-5 password-toggle-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="newPassword" class="block text-sm font-medium text-gray-700">New
                                            Password</label>
                                        <div class="relative">
                                            <input type="password" id="newPassword" name="new_password" required
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 pr-10">
                                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                                <i data-lucide="eye" class="h-5 w-5 password-toggle-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="confirmPassword"
                                            class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                        <div class="relative">
                                            <input type="password" id="confirmPassword" name="confirm_password" required
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 pr-10">
                                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                                <i data-lucide="eye" class="h-5 w-5 password-toggle-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex justify-end pt-2">
                                        <button type="submit" id="updatePasswordBtn"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update
                                            Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Right Column: Activity Log -->
                        <div class="bg-white rounded-xl shadow-lg p-6 lg:col-span-1 lg:sticky lg:top-24">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">My Recent Activity</h3>
                            <div id="activity-log-container"
                                class="space-y-4 max-h-[600px] overflow-y-auto hide-scrollbar">
                                <!-- Activity log will be populated here -->
                                <p class="text-gray-500">Loading activity...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings  Content -->
                <div id="settings-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Settings</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Brand Information Card -->
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Brand Information
                            </h3>
                            <form id="brand-info-form" class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Brand Logo</label>
                                    <div class="mt-2 flex items-center space-x-4">
                                        <img id="brandLogoPreview"
                                            src="https://placehold.co/100x100/E2E8F0/4A5568?text=Logo" alt="Brand Logo"
                                            class="w-24 h-24 rounded-full object-cover bg-gray-200">
                                        <div id="brandLogoUploadContainer" class="hidden">
                                            <label for="brandLogo"
                                                class="cursor-pointer bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                <span>Change</span>
                                                <input id="brandLogo" name="brand_logo" type="file" class="sr-only">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="brandName" class="block text-sm font-medium text-gray-700">Brand
                                        Name</label>
                                    <input type="text" id="brandName" name="brand_name" value="FoodHub" disabled
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100">
                                </div>
                                <div>
                                    <label for="contactPhone" class="block text-sm font-medium text-gray-700">Contact
                                        Phone</label>
                                    <input type="text" id="contactPhone" name="contact_phone" value="+977-9805792502"
                                        disabled
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100">
                                </div>
                                <div>
                                    <label for="contactEmail" class="block text-sm font-medium text-gray-700">Contact
                                        Email</label>
                                    <input type="email" id="contactEmail" name="contact_email" value="info@mrtyson.me"
                                        disabled
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100">
                                </div>
                                <div>
                                    <label for="officeAddress" class="block text-sm font-medium text-gray-700">Office
                                        Address</label>
                                    <textarea id="officeAddress" name="office_address" rows="3" disabled
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100"></textarea>
                                </div>
                                <div id="brand-info-buttons" class="flex justify-end space-x-3 pt-2">
                                    <button type="button" id="editBrandInfoBtn"
                                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</button>
                                    <button type="button" id="saveBrandInfoBtn"
                                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 hidden">Save
                                        Changes</button>
                                    <button type="button" id="cancelBrandInfoBtn"
                                        class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 hidden">Cancel</button>
                                </div>
                            </form>
                        </div>
                        <!-- Add New Admin Card -->
                        <div class="bg-white rounded-xl shadow-lg p-6 lg:sticky lg:top-24">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Add New Super Admin
                            </h3>
                            <form id="add-admin-form" class="space-y-4">
                                <div>
                                    <label for="adminFullName" class="block text-sm font-medium text-gray-700">Full
                                        Name</label>
                                    <input type="text" id="adminFullName" name="full_name" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                </div>
                                <div>
                                    <label for="adminUsername"
                                        class="block text-sm font-medium text-gray-700">Username</label>
                                    <input type="text" id="adminUsername" name="username" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                </div>
                                <div>
                                    <label for="adminEmail" class="block text-sm font-medium text-gray-700">Email
                                        Address</label>
                                    <input type="email" id="adminEmail" name="email" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                </div>
                                <div>
                                    <label for="adminPassword"
                                        class="block text-sm font-medium text-gray-700">Password</label>
                                    <input type="password" id="adminPassword" name="password" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Add
                                        Admin</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container"></div>


    <!-- Customer Details Modal -->
    <div id="customer-details-modal"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay ">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 id="customer-modal-title" class="text-2xl font-bold text-gray-800">Customer Details</h3>
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none"
                    onclick="closeModal('customer-details-modal')">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div id="customer-modal-loading" class="text-center text-gray-500 py-4">Loading details...</div>

            <div class="modal-body overflow-y-auto max-h-[70vh] pr-2 hide-scrollbar">
                <div id="customer-details-view" class="text-gray-700 space-y-2 hidden">
                    <!-- Details populated by JS for view mode -->
                </div>
                <form id="customer-form" class="space-y-4 hidden">
                    <input type="hidden" name="id" id="customerId">
                    <div>
                        <label for="customerFullName" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" id="customerFullName" name="full_name" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="customerEmail" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="customerEmail" name="email" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="customerPhone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" id="customerPhone" name="phone" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="customerAddress" class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea id="customerAddress" name="address" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"></textarea>
                    </div>
                    <div>
                        <label for="customerStatus" class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="customerStatus" name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="deleteCustomerBtn"
                    class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors duration-200 hidden">Delete
                </button>
                <button id="editCustomerBtnModal"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors duration-200 hidden">Edit
                </button>
                <button id="saveCustomerBtn"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors duration-200 hidden">Save
                    Changes</button>
                <button id="cancelCustomerBtn"
                    class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors duration-200 hidden"
                    onclick="closeModal('customer-details-modal')">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Restaurant Details Modal -->
    <div id="restaurant-details-modal"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 id="restaurant-modal-title" class="text-2xl font-bold text-gray-800">Restaurant Details</h3>
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none"
                    onclick="closeModal('restaurant-details-modal')">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div id="restaurant-modal-loading" class="text-center text-gray-500 py-4">Loading details...</div>

            <div class="modal-body overflow-y-auto max-h-[70vh] pr-2 hide-scrollbar">
                <div id="restaurant-details-view" class="text-gray-700 space-y-2 hidden">
                    <!-- Details populated by JS for view mode -->
                </div>
                <form id="restaurant-form" class="space-y-4 hidden">
                    <input type="hidden" name="id" id="restaurantId">
                    <div>
                        <label for="restaurantOwnerName" class="block text-sm font-medium text-gray-700">Owner
                            Name</label>
                        <input type="text" id="restaurantOwnerName" name="owner_name" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="restaurantName" class="block text-sm font-medium text-gray-700">Restaurant
                            Name</label>
                        <input type="text" id="restaurantName" name="restaurant_name" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="restaurantEmail" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="restaurantEmail" name="email" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="restaurantPhone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" id="restaurantPhone" name="phone" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="restaurantLocation" class="block text-sm font-medium text-gray-700">Location</label>
                        <textarea id="restaurantLocation" name="location" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"></textarea>
                    </div>
                    <div>
                        <label for="restaurantPanNo" class="block text-sm font-medium text-gray-700">PAN Number</label>
                        <input type="text" id="restaurantPanNo" name="pan_no"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label for="restaurantStatus" class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="restaurantStatus" name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                            <option value="1">Approved</option>
                            <option value="0">Pending</option>
                            <option value="2">Rejected</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="deleteRestaurantBtn"
                    class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors duration-200 hidden">Delete
                </button>
                <button id="editRestaurantBtnModal"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors duration-200 hidden">Edit
                </button>
                <button id="approveRestaurantBtn"
                    class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-700 transition-colors duration-200 hidden">Approve
                </button>
                <button id="saveRestaurantBtn"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors duration-200 hidden">Save
                    Changes</button>
                <button id="cancelRestaurantBtn"
                    class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors duration-200 hidden"
                    onclick="closeModal('restaurant-details-modal')">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Restaurant Approval Modal -->
    <div id="restaurant-approval-modal"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 id="approval-modal-title" class="text-2xl font-bold text-gray-800">Review Application</h3>
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none"
                    onclick="closeModal('restaurant-approval-modal')">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div id="approval-modal-loading" class="text-center text-gray-500 py-4">Loading details...</div>

            <div class="modal-body overflow-y-auto max-h-[70vh] pr-2">
                <div id="approval-details-view" class="text-gray-700 space-y-2 hidden">
                    <!-- Details will be populated by JavaScript -->
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="rejectApprovalBtn"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors duration-200 hidden">Reject</button>
                <button id="approveApprovalBtn"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors duration-200 hidden">Approve</button>
                <button
                    class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors duration-200"
                    onclick="closeModal('restaurant-approval-modal')">Cancel</button>
            </div>
        </div>
    </div>


    <!-- Admin Edit Modal -->
    <div id="admin-edit-modal"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-800">Edit Super Admin</h3>
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none"
                    onclick="closeModal('admin-edit-modal')">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <form id="admin-edit-form" class="space-y-4">
                <input type="hidden" id="editAdminId" name="id">
                <input type="hidden" id="editAdminUserId" name="user_id">
                <div>
                    <label for="editAdminFullName" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" id="editAdminFullName" name="full_name" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                </div>
                <div>
                    <label for="editAdminUsername" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="editAdminUsername" name="username" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                </div>
                <div>
                    <label for="editAdminEmail" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" id="editAdminEmail" name="email" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                </div>
                <div>
                    <label for="editAdminPassword" class="block text-sm font-medium text-gray-700">New Password
                        (optional)</label>
                    <input type="password" id="editAdminPassword" name="password"
                        placeholder="Leave blank to keep current password"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                </div>
            </form>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="saveAdminChangesBtn"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Save Changes</button>
                <button type="button" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400"
                    onclick="closeModal('admin-edit-modal')">Cancel</button>
            </div>
        </div>
    </div>
<script src="js/super_admin_dashboard.js"></script>
</body>

</html>