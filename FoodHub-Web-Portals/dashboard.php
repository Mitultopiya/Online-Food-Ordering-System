<?php
session_start(); // Start or resume the session

// Check if the user is logged in and is a restaurant admin.
if (!isset($_SESSION['restaurant_id']) || $_SESSION['user_role_id'] != 2) {
    // If not logged in or not a restaurant admin, redirect to the login page
    header("Location: login.php");
    exit(); // Stop the script from running further
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Admin Dashboard for Food Ordering System</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tone.js for sound notifications -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tone/14.7.77/Tone.js"></script>
    <!-- jsPDF library and plugins for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <!-- Lucide Icons CDN (for icons like Home, ShoppingCart, etc.) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Chart.js Plugin for Gradient Backgrounds -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-gradient"></script>
     <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tone.js for sound notifications -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tone/14.8.49/Tone.js"></script>
    <!-- Reports JavaScript -->
    <script src="js/reports.js"></script>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body class="bg-gray-100 text-gray-900 antialiased">
    <!-- Main Flex Container -->
    <div class="flex flex-col lg:flex-row min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar fixed inset-y-0 left-0 w-64 bg-gray-900 text-white p-6 z-40 -translate-x-full lg:translate-x-0 lg:fixed lg:h-full lg:rounded-tr-lg lg:rounded-br-lg">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-2xl font-bold text-indigo-400">Admin Panel</h2>
                <button id="close-sidebar" class="lg:hidden text-gray-400 hover:text-white focus:outline-none">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>
            <nav>
                <ul>
                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 bg-indigo-700 text-white shadow-md" data-section="dashboard">
                            <i data-lucide="home" class="mr-3"></i>
                            Dashboard
                        </button>
                    </li>

                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white" data-section="live-orders">
                            <i data-lucide="radio-tower" class="mr-3"></i>
                            Live Orders
                        </button>
                    </li>

                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white" data-section="orders">
                            <i data-lucide="shopping-cart" class="mr-3"></i>
                            Orders
                        </button>
                    </li>
                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white" data-section="menu">
                            <i data-lucide="book-open" class="mr-3"></i>
                            Menu Items
                        </button>
                    </li>
                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white" data-section="customers">
                            <i data-lucide="users" class="mr-3"></i>
                            Customers
                        </button>
                    </li>
                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white" data-section="staff">
                            <i data-lucide="briefcase" class="mr-3"></i>
                            Staff
                        </button>
                    </li>

                    <li class="mb-4">
                        <button class="sidebar-link flex items-center w-full px-4 py-2 rounded-lg text-lg font-medium transition duration-200 text-gray-300 hover:bg-gray-700 hover:text-white" data-section="reports">
                            <i data-lucide="bar-chart-2" class="mr-3"></i>
                            Reports
                        </button>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-h-screen lg:ml-64">
            <!-- Header -->
            <header class="bg-white shadow-md p-4 flex items-center justify-between lg:justify-end sticky top-0 z-30 rounded-bl-lg rounded-br-lg relative">
                <button id="open-sidebar" class="lg:hidden text-gray-700 hover:text-gray-900 focus:outline-none">
                    <i data-lucide="menu" class="w-7 h-7"></i>
                </button>
                <div class="flex items-center lg:absolute lg:left-4">
                    <img id="headerBrandLogo" src="https://placehold.co/32x32/E2E8F0/4A5568?text=FD" alt="Brand Logo" class="w-8 h-8 mr-2 rounded-md object-cover">
                    <span id="headerBrandName" class="text-2xl font-bold text-gray-800">FoodHub</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span id="restaurantGreeting" class="text-gray-700 font-medium hidden sm:block">Hi, loading...</span>

                    <!-- Notification Button -->
                    <div class="relative inline-block text-left">
                        <button id="notification-button" class="relative flex items-center justify-center w-10 h-10 rounded-full text-gray-700 bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            <span id="notification-badge" class="absolute -top-1 -right-1 flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">0</span>
                        </button>
                        <div id="notification-dropdown-menu" class="absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden opacity-0 transition-all duration-200 ease-in-out">
                            <div class="p-4">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                                    <span id="notification-count" class="text-sm text-gray-500">0 new</span>
                                </div>
                                <div id="notification-list" class="space-y-4 max-h-96 overflow-y-auto">
                                    <!-- Notifications will be populated here -->
                                    <div class="text-sm text-gray-500 text-center py-4">No new notifications</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative inline-block text-left">
                        <button id="profile-menu-button" class="flex items-center justify-center w-10 h-10 bg-indigo-500 rounded-full text-white font-bold text-lg cursor-pointer transition-all duration-200 ease-in-out hover:bg-indigo-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-75">
                            <i data-lucide="user" class="w-6 h-6"></i>
                        </button>
                        <div id="profile-dropdown-menu" class="profile-dropdown absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden opacity-0 profile-dropdown-transition">
                            <div class="py-1" role="menu" aria-orientation="vertical" aria-labelledby="profile-menu-button">
                                <button class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150 rounded-md mx-2 my-1" role="menuitem" data-section="profile">
                                    <i data-lucide="user-circle" class="w-5 h-5 mr-3"></i>
                                    My Profile
                                </button>
                                <button id="logout-button" class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors duration-150 rounded-md mx-2 my-1" role="menuitem">
                                    <i data-lucide="log-out" class="w-5 h-5 mr-3"></i>
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Dashboard Content -->
                <div id="dashboard-content" class="content-section">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Overview</h2>
                    <!-- Updated Dashboard Cards Section -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Total Orders Card -->
                        <div id="total-orders-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-indigo-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="clipboard-list" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Orders</div>
                                <div id="total-orders-stat" class="text-3xl font-bold mt-1">100</div>
                            </div>
                        </div>

                        <!-- Total Revenue Card -->
                        <div id="total-revenue-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-green-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="indian-rupee" class="w-8 h-8"></i>
                                <!--<span class="text-xl font-bold">रु</span> -->
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Revenue</div>
                                <div class="text-3xl font-bold mt-1">रु75,200</div>
                            </div>
                        </div>

                        <!-- Total Customers Card -->
                        <div id="total-customers-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-blue-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="users" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Customers</div>
                                <div class="text-3xl font-bold mt-1">180</div>
                            </div>
                        </div>

                        <!-- Completed Orders Card -->
                        <div id="completed-orders-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-purple-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Completed Orders</div>
                                <div class="text-3xl font-bold mt-1">1200</div>
                            </div>
                        </div>

                        <!-- Pending Orders Card -->
                        <div id="pending-orders-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-yellow-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="clock" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Pending Orders</div>
                                <div class="text-3xl font-bold mt-1">25</div>
                            </div>
                        </div>

                        <!-- Cancelled Orders Card -->
                        <div id="cancelled-orders-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-red-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="x-circle" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Cancelled Orders</div>
                                <div class="text-3xl font-bold mt-1">15</div>
                            </div>
                        </div>

                        <!-- Total Menu Items Card -->
                        <div id="menu-items-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-pink-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="utensils" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Menu Items</div>
                                <div class="text-3xl font-bold mt-1">42</div>
                            </div>
                        </div>

                        <!-- Total Staff Card -->
                        <div id="staff-card" class="p-6 rounded-xl shadow-lg flex items-center space-x-4 bg-cyan-600 text-white cursor-pointer transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-105">
                            <div class="p-3 rounded-full bg-white bg-opacity-20">
                                <i data-lucide="user-cog" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium opacity-80">Total Staff</div>
                                <div class="text-3xl font-bold mt-1" id="total-staff-count">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-6">Recent Orders</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 rounded-tl-lg font-bold">Order ID</th>
                                        <th class="px-5 py-3 font-bold">Customer</th>
                                        <th class="px-5 py-3 font-bold">Total</th>
                                        <th class="px-5 py-3 font-bold">Status</th>
                                        <th class="px-5 py-3 rounded-tr-lg font-bold">Date</th>
                                    </tr>
                                </thead>
                                <tbody id="recent-orders-table-body"></tbody>
                            </table>
                        </div>
                        <!-- Adding a dropdown arrow to navigate to the full orders section -->
                        <div class="mt-4 text-center">
                            <button id="view-all-orders-btn" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                View All Orders
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-6">Top Selling Items</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 text-center font-bold">No.</th>
                                        <th class="px-5 py-3 text-left font-bold">Item Name</th>
                                        <th class="px-5 py-3 text-center font-bold">Quantity Sold</th>
                                        <th class="px-5 py-3 text-right font-bold">Revenue (रु)</th>
                                    </tr>
                                </thead>
                                <tbody id="top-selling-items-table-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <!-- Live Orders Content -->
                <div id="live-orders-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Incoming Orders</h2>
                    <div id="live-orders-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <!-- Live order cards will be populated here -->
                    </div>
                </div>

                <!-- Orders Content -->
                <div id="orders-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">All Orders</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-center mb-4 space-y-3 sm:space-y-0">
                            <div id="order-status-filters" class="flex flex-wrap gap-2">
                                <button data-status="all" class="order-filter-btn bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium">All</button>
                                <button data-status="pending" class="order-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">Pending</button>
                                <button data-status="preparing" class="order-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">Preparing</button>
                                <button data-status="delivering" class="order-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">Delivering</button>
                                <button data-status="completed" class="order-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">Completed</button>
                                <button data-status="cancelled" class="order-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">Cancelled</button>
                            </div>
                            <div class="relative w-full sm:w-auto sm:max-w-xs">
                                <input type="text" id="orderSearchInput" placeholder="Search by ID or Customer..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 rounded-tl-lg font-bold">Order ID</th>
                                        <th class="px-5 py-3 font-bold">Customer</th>
                                        <th class="px-5 py-3 font-bold">Total</th>
                                        <th class="px-5 py-3 font-bold">Status</th>
                                        <th class="px-5 py-3 font-bold">Date</th>
                                        <th class="px-5 py-3 rounded-tr-lg font-bold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="all-orders-table-body">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Menu Items Content -->
                <div id="menu-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Menu Management</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <!-- Updated header with button and search in one line -->
                        <div class="section-header">
                            <button id="toggle-add-item-form-btn" class="px-6 py-3 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition-colors duration-200">
                                Add New Item
                            </button>

                            <div id="menu-search-container" class="search-container">
                                <input type="text" id="menuSearchInput" placeholder="Search Menus..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <div id="menu-items-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6"></div>

                        <div id="add-menu-item-form-container" class="hidden mt-6">
                            <h3 class="text-2xl font-semibold text-gray-800 mb-6">Add New Menu Item</h3>
                            <form id="add-menu-item-form" class="space-y-4" enctype="multipart/form-data">
                                <div>
                                    <label for="item_name" class="block text-sm font-medium text-gray-700">Item
                                        Name</label>
                                    <input type="text" id="item_name" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="item_category_id" class="block text-sm font-medium text-gray-700">Category</label>
                                    <select id="item_category_id" name="category_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">Select a category</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="item_description" class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea id="item_description" name="description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                                <div>
                                    <label for="item_price" class="block text-sm font-medium text-gray-700">Price
                                        (रु)</label>
                                    <input type="number" id="item_price" name="price" step="0.01" min="0" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="item_image" class="block text-sm font-medium text-gray-700">Item
                                        Image</label>
                                    <input type="file" id="item_image" name="img" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="item_is_available" name="is_available" checked class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="item_is_available" class="ml-2 block text-sm text-gray-900">Available</label>
                                </div>
                                <div id="add-item-message" class="text-sm font-medium"></div>
                                <div>
                                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                                        Add Item
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Customers Content -->
                <div id="customers-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Customer Management</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <!-- Header with search -->
                        <div class="flex justify-end mb-6">
                            <div class="relative w-full sm:w-auto sm:max-w-xs">
                                <input type="text" id="customerSearchInput" placeholder="Search customers..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <th class="px-5 py-3 rounded-tl-lg text-left font-bold">ID</th>
                                        <th class="px-5 py-3 text-left font-bold">Name</th>
                                        <th class="px-5 py-3 text-left font-bold">Email</th>
                                        <th class="px-5 py-3 text-left font-bold">Phone</th>
                                        <th class="px-5 py-3 text-center font-bold">Orders with Us</th>
                                        <th class="px-5 py-3 text-center font-bold">Amount Spent</th>
                                        <th class="px-5 py-3 rounded-tr-lg text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="customers-table-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>



                <!-- Reports Content -->
                <div id="reports-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Analytics & Reports</h2>

                    <!-- Export PDF Button -->
                    <div class="flex justify-end mb-4">
                        <button id="export-pdf-btn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition-colors duration-200 flex items-center">
                            <i data-lucide="file-text" class="w-5 h-5 mr-2"></i>
                            Export as PDF
                        </button>
                    </div>

                    <!-- Date Range Controls -->
                    <div class="flex flex-col sm:flex-row sm:items-end sm:space-x-4 gap-4 mb-6 bg-white p-4 rounded-lg shadow">
                        <!-- Date Range Preset Dropdown -->
                        <div class="w-full sm:w-48">
                            <label for="date-range-preset" class="block text-sm font-medium text-gray-700">Date Range</label>
                            <select id="date-range-preset" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="all">All Time</option>
                                <option value="today">Today</option>
                                <option value="7">Last 7 Days</option>
                                <option value="30" selected>Last 30 Days</option>
                                <option value="custom">Custom Date</option>
                            </select>
                        </div>

                        <!-- Custom Date Picker -->
                        <div id="custom-date-inputs" class="hidden w-full sm:w-48">
                            <label for="specific-date" class="block text-sm font-medium text-gray-700">Select Date</label>
                            <input type="date" id="specific-date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>



                    <!-- Analytics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <!-- Revenue Card -->
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold text-gray-700">Total Revenue</h3>
                                <i data-lucide="trending-up" class="text-green-500"></i>
                            </div>
                            <p id="total-revenue" class="text-2xl font-bold text-gray-900">₹0.00</p>
                            <p class="text-sm text-gray-500">For selected period</p>
                        </div>

                        <!-- Orders Card -->
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold text-gray-700">Total Orders</h3>
                                <i data-lucide="shopping-cart" class="text-blue-500"></i>
                            </div>
                            <p id="total-orders" class="text-2xl font-bold text-gray-900">0</p>
                            <p class="text-sm text-gray-500">For selected period</p>
                        </div>

                        <!-- Completed Orders Card -->
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold text-gray-700">Completed Orders</h3>
                                <i data-lucide="check-circle" class="text-green-500"></i>
                            </div>
                            <p id="completed-orders" class="text-2xl font-bold text-gray-900">0</p>
                            <p class="text-sm text-gray-500">For selected period</p>
                        </div>

                        <!-- Average Order Value Card -->
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold text-gray-700">Avg. Order Value</h3>
                                <i data-lucide="indian-rupee" class="text-purple-500"></i>
                            </div>
                            <p id="avg-order-value" class="text-2xl font-bold text-gray-900">₹0.00</p>
                            <p class="text-sm text-gray-500">For selected period</p>
                        </div>
                    </div>

                    <!-- Charts Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- Revenue Chart -->
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-700">Revenue Trends</h3>
                                <select id="view-by" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="daily">Daily</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                            <div class="h-80">
                                <canvas id="revenue-chart"></canvas>
                            </div>
                        </div>

                        <!-- Order Status Chart -->
                        <div class="bg-white rounded-lg shadow p-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Order Status Distribution</h3>
                            <div class="h-80">
                                <canvas id="order-status-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Best Selling Items Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-700">Best Selling Items</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rank</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item Name</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Orders</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity Sold</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody id="bestselling-items-body" class="bg-white divide-y divide-gray-200">
                                    <!-- Data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Staff Content -->
                <div id="staff-content" class="content-section hidden">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Staff Management</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div id="staff-list-container">
                            <!-- Header with button and search/filters -->
                            <div class="section-header">
                                <button id="toggle-add-staff-form-btn" class="px-6 py-3 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition-colors duration-200">
                                    Add New Staff
                                </button>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <div class="relative w-full sm:w-auto">
                                        <input type="text" id="staff-search" placeholder="Search staff..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i data-lucide="search" class="h-5 w-5 text-gray-400"></i>
                                        </div>
                                    </div>
                                    <select id="staff-role-filter" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">All Roles</option>
                                        <option value="chef">Chef</option>
                                        <option value="waiter">Waiter</option>
                                        <option value="delivery_staff">Delivery Staff</option>
                                        <option value="cashier">Cashier</option>
                                        <option value="manager">Manager</option>
                                        <option value="kitchen_staff">Kitchen Staff</option>
                                        <option value="cleaner">Cleaner</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <select id="staff-status-filter" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">All Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full leading-normal">
                                    <thead>
                                        <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                            <th class="px-6 py-3">No.</th>
                                            <th class="px-6 py-3">Staff Name</th>
                                            <th class="px-6 py-3">Phone</th>
                                            <th class="px-6 py-3">Email</th>
                                            <th class="px-6 py-3">Role</th>
                                            <th class="px-6 py-3 text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="staff-table-body">
                                        <!-- Staff data will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Add New Staff Form Container -->
                        <div id="add-staff-form-container" class="hidden">
                            <div class="flex justify-between items-center mb-6">
                                <button id="show-all-staffs-btn" class="px-6 py-3 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition-colors duration-200 flex items-center">
                                    <i data-lucide="chevron-left" class="w-5 h-5 mr-2"></i>
                                    Show All Staffs
                                </button>

                            </div>
                            <form id="add-staff-form" class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="staff_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                        <input type="text" id="staff_name" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label for="staff_gender" class="block text-sm font-medium text-gray-700">Gender</label>
                                        <select id="staff_gender" name="gender" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="staff_phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                        <input type="tel" id="staff_phone" name="phone" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label for="staff_email" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" id="staff_email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                </div>
                                <div>
                                    <label for="staff_address" class="block text-sm font-medium text-gray-700">Address</label>
                                    <textarea id="staff_address" name="address" rows="3" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="staff_role" class="block text-sm font-medium text-gray-700">Role</label>
                                        <select id="staff_role" name="role" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="chef">Chef</option>
                                            <option value="waiter">Waiter</option>
                                            <option value="delivery_staff">Delivery Staff</option>
                                            <option value="cashier">Cashier</option>
                                            <option value="manager">Manager</option>
                                            <option value="kitchen_staff">Kitchen Staff</option>
                                            <option value="cleaner">Cleaner</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="staff_joining_date" class="block text-sm font-medium text-gray-700">Joining Date</label>
                                        <input type="date" id="staff_joining_date" name="joining_date" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label for="staff_salary" class="block text-sm font-medium text-gray-700">Salary (Optional)</label>
                                        <input type="number" id="staff_salary" name="salary" step="0.01" min="0" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label for="staff_working_hours" class="block text-sm font-medium text-gray-700">Working Hours (Optional)</label>
                                        <input type="text" id="staff_working_hours" name="working_hours" placeholder="e.g., 9am - 5pm" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="staff_id_proof_type" class="block text-sm font-medium text-gray-700">ID Proof Type (Optional)</label>
                                        <input type="text" id="staff_id_proof_type" name="id_proof_type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label for="staff_id_proof_number" class="block text-sm font-medium text-gray-700">ID Proof Number (Optional)</label>
                                        <input type="text" id="staff_id_proof_number" name="id_proof_number" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                </div>
                                <div id="add-staff-message" class="text-sm font-medium"></div>
                                <div>
                                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        Add Staff Member
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- Profile Section -->
                <div id="profile-section" class="content-section hidden">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-800">Restaurant Profile</h2>
                        <div class="flex items-center space-x-2">

                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Left Column - Logo and Quick Stats -->
                        <div class="space-y-6">
                            <!-- Logo Card -->
                            <div class="bg-white rounded-xl shadow-lg p-6">
                                <div class="text-center">
                                    <div class="relative group mb-4">
                                        <img id="restaurant-logo" src="./assets/images/logo.png" alt="Restaurant Logo" class="w-48 h-48 object-cover rounded-xl mx-auto border-4 border-gray-200">
                                        <div id="logo-overlay" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 hidden">
                                            <label class="bg-white text-gray-800 px-4 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition-colors">
                                                <i data-lucide="camera" class="w-5 h-5 inline-block mr-2"></i>
                                                Change Logo
                                                <input type="file" id="logo-upload" class="hidden" accept="image/*" disabled>
                                            </label>
                                        </div>
                                    </div>
                                    <h3 id="display-restaurant-name" class="text-xl font-bold text-gray-800 mt-4"></h3>
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="bg-white rounded-xl shadow-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Information</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Member Since</span>
                                        <span id="member-since" class="font-medium"></span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Account Status</span>
                                        <span id="restaurant-active-badge" class="flex items-center px-3 py-1 rounded-full text-xs font-medium"></span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Total Orders</span>
                                        <span id="quick-total-orders" class="font-medium">0</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Total Menu Items</span>
                                        <span id="quick-total-menus" class="font-medium">0</span>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Profile Details Form -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-xl shadow-lg p-6">
                                <div class="border-b border-gray-200 pb-4 mb-6">
                                    <h3 class="text-xl font-semibold text-gray-800"> Profile Information</h3>
                                </div>

                                <form id="profile-form" class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Business Information -->
                                        <div class="space-y-6">
                                            <h4 class="text-lg font-medium text-gray-900">Business Information</h4>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Restaurant Name</label>
                                                <input type="text" id="restaurant-name" name="restaurant_name" required disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">PAN Number</label>
                                                <input type="text" id="pan-no" name="pan_no" required disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Business Location</label>
                                                <input type="text" id="location" name="location" required disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                        </div>

                                        <!-- Contact Information -->
                                        <div class="space-y-6">
                                            <h4 class="text-lg font-medium text-gray-900">Contact Information</h4>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Owner Name</label>
                                                <input type="text" id="owner-name" name="owner_name" required disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                                                <input type="email" id="email" name="email" required disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                                <input type="tel" id="phone" name="phone" required disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="border-t border-gray-200 pt-6 mt-6">
                                        <div class="flex items-center justify-end">
                                            <div class="space-x-3">
                                                <div class="flex items-center space-x-4">
                                                    <button type="button" id="edit-profile-btn" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 flex items-center">
                                                        <i data-lucide="edit" class="w-4 h-4 mr-2"></i>
                                                        Edit Profile
                                                    </button>
                                                    <button type="submit" id="save-profile-btn" class="hidden px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 flex items-center">
                                                        <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                                                        Save Changes
                                                    </button>
                                                    <button type="button" id="cancel-edit-btn" class="hidden px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 flex items-center">
                                                        <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                                                        Cancel
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Security Settings Card -->
                            <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
                                <div class="flex items-center justify-between py-3">
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-800">Security</h3>
                                        <p class="text-sm text-gray-600 mt-1">Manage your account security settings</p>
                                    </div>
                                    <button type="button" id="change-password-btn" class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium flex items-center">
                                        <i data-lucide="key" class="w-4 h-4 mr-2"></i>
                                        Change Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container"></div>


    <!-- Add Category Modal -->
    <div id="add-category-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">Add New Category</h3>
                <form id="add-category-form" class="space-y-4">
                    <div>
                        <label for="category_name" class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                        <input type="text" id="category_name" name="category_name" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="category_description" class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                        <textarea id="category_description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-add-category" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Change Password Modal -->
    <div id="change-password-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 border-b">
                <h3 class="text-xl font-semibold text-gray-900">Change Password</h3>
                <button id="cancel-password-change" class="text-gray-400 hover:text-gray-500">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <form id="change-password-form" class="space-y-4">
                    <!-- Current Password Field -->
                    <div class="relative">
                        <label for="current-password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                        <div class="relative">
                            <input type="password" id="current-password" name="current-password"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 pr-10"
                                required>
                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i data-lucide="eye" class="h-5 w-5 password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- New Password Field -->
                    <div class="relative">
                        <label for="new-password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <div class="relative">
                            <input type="password" id="new-password" name="new-password"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 pr-10"
                                required>
                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i data-lucide="eye" class="h-5 w-5 password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="relative">
                        <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                        <div class="relative">
                            <input type="password" id="confirm-password" name="confirm-password"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 pr-10"
                                required>
                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i data-lucide="eye" class="h-5 w-5 password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-password-change-btn" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Menu Item Details Modal -->
    <div id="menu-item-details-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 id="menu-item-modal-title" class="text-2xl font-bold text-gray-800">Menu Item Details</h3>
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeModal('menu-item-details-modal')">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <div id="menu-item-modal-loading" class="text-center text-gray-500 py-4">Loading details...</div>
            <div class="modal-body overflow-y-auto max-h-[70vh] pr-2 hide-scrollbar">
                <div id="menu-item-details-view" class="text-gray-700 space-y-2 hidden"></div>
                <form id="menu-item-edit-form" class="space-y-4 hidden" enctype="multipart/form-data"></form>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="deleteMenuItemBtn" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 hidden">Delete</button>
                <button id="editMenuItemBtn" class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 hidden">Edit</button>
                <button id="saveMenuItemBtn" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 hidden">Save Changes</button>
                <button id="cancelEditMenuItemBtn" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 hidden">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Customer Details Modal -->
    <div id="customer-details-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-4xl modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 id="customer-modal-title" class="text-lg font-semibold text-gray-900">Customer Details</h3>
                <button onclick="closeModal('customer-details-modal')" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="customer-modal-loading" class="text-center text-gray-500 py-4">Loading details...</div>
            <div id="customer-modal-body" class="modal-body overflow-y-auto max-h-[70vh] pr-2 hide-scrollbar hidden">
                <!-- Content will be dynamically populated -->
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="order-details-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden modal-overlay">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-lg modal-content opacity-0">
            <div class="flex justify-between items-center mb-4">
                <h3 id="order-modal-title" class="text-2xl font-bold text-gray-800">Order Details</h3>
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeModal('order-details-modal')">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <div id="order-modal-loading" class="text-center text-gray-500 py-4">Loading details...</div>
            <div id="order-modal-body" class="modal-body overflow-y-auto max-h-[70vh] pr-2 hide-scrollbar hidden">
            </div>
            <div id="order-modal-footer" class="mt-6 flex justify-end space-x-3">
            </div>
        </div>
    </div>

    <!-- Staff Details Modal -->
    <div id="staff-details-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div id="staff-modal-container" class="bg-white rounded-lg shadow-xl w-full max-w-4xl border-2 border-gray-300" style="max-height: 98vh;">
            <!-- Fixed Header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-white rounded-t-lg">
                <h3 class="text-2xl font-semibold text-gray-900">Staff Information</h3>
                <button onclick="closeModal('staff-details-modal')" class="text-gray-400 hover:text-gray-500">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Scrollable Content -->
            <div class="overflow-y-auto hide-scrollbar" style="max-height: calc(98vh - 140px);">
                <div class="p-4">
                    <div id="staff-modal-loading" class="py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
                    </div>
                    <div id="staff-modal-content" class="hidden">
                        <!-- Content will be populated here -->
                    </div>
                </div>
            </div>

            <!-- Fixed Footer - This will be hidden in edit mode -->
            <div id="staff-view-footer" class="border-t border-gray-200 p-4 bg-white rounded-b-lg">
                <div class="flex justify-end space-x-3">
                    <button id="edit-staff-btn" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 flex items-center">
                        <i data-lucide="edit" class="w-4 h-4 mr-2"></i>
                        Edit Staff
                    </button>
                    <button id="staff-status-toggle-btn" class="px-4 py-2 text-white rounded-lg focus:outline-none focus:ring-2 flex items-center" data-active="true">
                        <i data-lucide="user-x" class="w-4 h-4 mr-2" id="staff-status-icon"></i>
                        <span id="staff-status-text">Deactivate Staff</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
<script src="js/dashboard.js"></script>
</body>

</html>