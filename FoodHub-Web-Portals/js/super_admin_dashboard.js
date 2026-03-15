
// Global variables for Firebase (even if not directly used for this feature, they are part of the environment)
const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : {};
const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

let allCustomers = []; // Store all customers for filtering
let allRestaurants = []; // Store all restaurants for filtering
let allAdmins = [];
let originalProfileInfo = {};

// --- START: Toast Notification Function ---
/**
 * Displays a toast notification.
 * @param {string} message The message to display.
* @param {string} type The type of toast ('success' or 'error').
* @param {number} duration The duration in milliseconds before the toast fades out.
*/
function showToast(message, type = 'success', duration = 5000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;

    const icon = type === 'success' ?
        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" /><polyline points="22 4 12 14.01 9 11.01" /></svg>' :
        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon"><circle cx="12" cy="12" r="10" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" /></svg>';

    toast.innerHTML = `
    ${icon}
    <span>${message}</span>
    <button class="toast-close">&times;</button>
    `;

    container.appendChild(toast);

    const removeToast = () => {
        toast.style.animation = 'fadeOut 0.5s forwards';
        toast.addEventListener('animationend', () => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, {
            once: true
        });
    };

    toast.querySelector('.toast-close').addEventListener('click', removeToast);

    setTimeout(removeToast, duration - 500); // Start fade-out before removal
}
// --- END: Toast Notification Function ---


document.addEventListener('DOMContentLoaded', () => {
    // --- Element Selections ---
    const sidebar = document.getElementById('sidebar');
    const openSidebarBtn = document.getElementById('open-sidebar');
    const closeSidebarBtn = document.getElementById('close-sidebar');
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    const contentSections = document.querySelectorAll('.content-section');

    const profileMenuButton = document.getElementById('profile-menu-button');
    const profileDropdownMenu = document.getElementById('profile-dropdown-menu');
    const logoutButton = document.getElementById('logout-button');
    const myProfileButton = document.getElementById('my-profile-button');


    const notificationButton = document.getElementById('notification-button');
    const notificationDropdownMenu = document.getElementById('notification-dropdown-menu');
    const notificationBadge = document.getElementById('notification-badge');
    const notificationList = document.getElementById('notification-list');

    const headerUserName = document.getElementById('header-user-name');
    const headerProfileImage = document.getElementById('header-profile-image');

    // My Profile Section Elements
    const profileInfoForm = document.getElementById('profile-info-form');
    const profileImagePreview = document.getElementById('profileImagePreview');
    const profileImageInput = document.getElementById('profileImageInput');
    const profileFullNameInput = document.getElementById('profileFullName');
    const profileEmailInput = document.getElementById('profileEmail');
    const profileUsernameInput = document.getElementById('profileUsername');
    const profileImageUploadContainer = document.getElementById('profileImageUploadContainer');
    const editProfileInfoBtn = document.getElementById('editProfileInfoBtn');
    const saveProfileInfoBtn = document.getElementById('saveProfileInfoBtn');
    const cancelProfileInfoBtn = document.getElementById('cancelProfileInfoBtn');
    const profileInfoInputs = profileInfoForm.querySelectorAll('input[name="full_name"], input[name="email"], input[name="username"]');

    const changePasswordForm = document.getElementById('change-password-form');
    const activityLogContainer = document.getElementById('activity-log-container');

    // Stat elements
    const totalRestaurantsStat = document.getElementById('total-restaurants-stat');
    const totalCustomersStat = document.getElementById('total-customers-stat');
    const totalOrdersStat = document.getElementById('total-orders-stat');
    const pendingRestaurantsStat = document.getElementById('pending-restaurants-stat');
    const approvedRestaurantsStat = document.getElementById('approved-restaurants-stat');
    const rejectedRestaurantsStat = document.getElementById('rejected-restaurants-stat');

    // Specific dashboard cards for click events
    const totalCustomersCard = document.getElementById('totalCustomersCard');
    const totalRestaurantsCard = document.getElementById('totalRestaurantsCard');
    const pendingRestaurantsCard = document.getElementById('pendingRestaurantsCard');
    const approvedRestaurantsCard = document.getElementById('approvedRestaurantsCard');
    const rejectedRestaurantsCard = document.getElementById('rejectedRestaurantsCard');


    // Table bodies
    const customersTableBody = document.getElementById('customers-table-body');
    const restaurantsTableBody = document.getElementById('restaurants-table-body');
    const adminsTableBody = document.getElementById('admins-table-body');

    // Search Inputs
    const customerSearchInput = document.getElementById('customerSearchInput');
    const restaurantSearchInput = document.getElementById('restaurantSearchInput');

    // Filter Dropdowns
    const restaurantStatusFilter = document.getElementById('restaurantStatusFilter');

    // Modals and their internal elements (Customer)
    const customerDetailsModal = document.getElementById('customer-details-modal');
    const customerModalTitle = document.getElementById('customer-modal-title');
    const customerModalLoading = document.getElementById('customer-modal-loading');
    const customerDetailsView = document.getElementById('customer-details-view');
    const customerForm = document.getElementById('customer-form');
    const customerIdInput = document.getElementById('customerId');
    const customerFullNameInput = document.getElementById('customerFullName');
    const customerEmailInput = document.getElementById('customerEmail');
    const customerPhoneInput = document.getElementById('customerPhone');
    const customerAddressInput = document.getElementById('customerAddress');
    const customerStatusSelect = document.getElementById('customerStatus');
    const deleteCustomerBtn = document.getElementById('deleteCustomerBtn');
    const editCustomerBtnModal = document.getElementById('editCustomerBtnModal');
    const saveCustomerBtn = document.getElementById('saveCustomerBtn');
    const cancelCustomerBtn = document.getElementById('cancelCustomerBtn');

    // Modals and their internal elements (Restaurant)
    const restaurantDetailsModal = document.getElementById('restaurant-details-modal');
    const restaurantModalTitle = document.getElementById('restaurant-modal-title');
    const restaurantModalLoading = document.getElementById('restaurant-modal-loading');
    const restaurantDetailsView = document.getElementById('restaurant-details-view');
    const restaurantForm = document.getElementById('restaurant-form');
    const restaurantIdInput = document.getElementById('restaurantId');
    const restaurantOwnerNameInput = document.getElementById('restaurantOwnerName');
    const restaurantNameInput = document.getElementById('restaurantName');
    const restaurantEmailInput = document.getElementById('restaurantEmail');
    const restaurantPhoneInput = document.getElementById('restaurantPhone');
    const restaurantLocationInput = document.getElementById('restaurantLocation');
    const restaurantPanNoInput = document.getElementById('restaurantPanNo');
    const restaurantStatusSelect = document.getElementById('restaurantStatus');
    const deleteRestaurantBtn = document.getElementById('deleteRestaurantBtn');
    const editRestaurantBtnModal = document.getElementById('editRestaurantBtnModal');
    const approveRestaurantBtn = document.getElementById('approveRestaurantBtn');
    const saveRestaurantBtn = document.getElementById('saveRestaurantBtn');
    const cancelRestaurantBtn = document.getElementById('cancelRestaurantBtn');

    // Restaurant Approval Modal Elements
    const restaurantApprovalModal = document.getElementById('restaurant-approval-modal');
    const approvalModalTitle = document.getElementById('approval-modal-title');
    const approvalModalLoading = document.getElementById('approval-modal-loading');
    const approvalDetailsView = document.getElementById('approval-details-view');
    const rejectApprovalBtn = document.getElementById('rejectApprovalBtn');
    const approveApprovalBtn = document.getElementById('approveApprovalBtn');

    // Settings Section Elements
    const brandInfoForm = document.getElementById('brand-info-form');
    const editBrandInfoBtn = document.getElementById('editBrandInfoBtn');
    const saveBrandInfoBtn = document.getElementById('saveBrandInfoBtn');
    const cancelBrandInfoBtn = document.getElementById('cancelBrandInfoBtn');
    const brandInfoInputs = brandInfoForm.querySelectorAll('input[type="text"], input[type="email"], textarea');
    const brandLogoUploadContainer = document.getElementById('brandLogoUploadContainer');
    const addAdminForm = document.getElementById('add-admin-form');
    const brandLogoPreview = document.getElementById('brandLogoPreview');
    const brandNameInput = document.getElementById('brandName');
    const contactPhoneInput = document.getElementById('contactPhone');
    const contactEmailInput = document.getElementById('contactEmail');
    const officeAddressInput = document.getElementById('officeAddress');
    const brandLogoInput = document.getElementById('brandLogo');
    const headerBrandLogo = document.getElementById('headerBrandLogo');
    const headerBrandName = document.getElementById('headerBrandName');


    const adminEditModal = document.getElementById('admin-edit-modal');
    const adminEditForm = document.getElementById('admin-edit-form');
    const saveAdminChangesBtn = document.getElementById('saveAdminChangesBtn');


    // --- Basic Null Checks for Modal Elements (Crucial for debugging) ---
    if (!restaurantApprovalModal) console.error("FATAL ERROR: #restaurant-approval-modal not found!");
    if (!approvalModalTitle) console.error("FATAL ERROR: #approval-modal-title not found!");
    if (!approvalModalLoading) console.error("FATAL ERROR: #approval-modal-loading not found!");
    if (!approvalDetailsView) console.error("FATAL ERROR: #approval-details-view not found!");
    if (!rejectApprovalBtn) console.error("FATAL ERROR: #rejectApprovalBtn not found!");
    if (!approveApprovalBtn) console.error("FATAL ERROR: #approveApprovalBtn not found!");


    // --- Utility Functions ---

    // Make these functions available globally
    window.openModal = openModal;
    window.closeModal = closeModal;

    // START: UPDATED FUNCTION
    /**
     * A robust function to send data to the server.
     * It automatically handles FormData (for files) and JSON objects.
     * @param {string} url The endpoint URL.
* @param {FormData | Object} data The data to send.
* @returns {Promise < Object >} The JSON response from the server.
*/
    async function postData(url, data) {
        try {
            const isFormData = data instanceof FormData;

            // If data is not FormData, it's a plain object, so stringify it for the body.
            const body = isFormData ? data : JSON.stringify(data);

            // Set headers only for JSON data. For FormData, the browser sets it automatically.
            const headers = isFormData ? {} : {
                'Content-Type': 'application/json'
            };

            const response = await fetch(url, {
                method: 'POST',
                headers: headers,
                body: body
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            console.error('Fetch Error:', error);
            showToast('An error occurred while communicating with the server.', 'error');
            return {
                success: false,
                message: 'Network or server error.'
            };
        }
    }
    // END: UPDATED FUNCTION


    // Function to toggle sidebar visibility
    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
    }

    // Event Listeners for sidebar toggle
    openSidebarBtn.addEventListener('click', toggleSidebar);
    closeSidebarBtn.addEventListener('click', toggleSidebar);

    // Generic function to toggle dropdowns
    function toggleDropdown(button, dropdown) {
        dropdown.classList.toggle('hidden');
        // Use a short timeout to allow the 'hidden' class to be removed before starting transition
        setTimeout(() => {
            dropdown.classList.toggle('opacity-0');
            dropdown.classList.toggle('opacity-100');
            dropdown.classList.toggle('dropdown-transition');
        }, 10);
    }

    // Generic function to close dropdowns when clicking outside
    function closeDropdowns(event) {
        if (!profileDropdownMenu.contains(event.target) && !profileMenuButton.contains(event.target)) {
            profileDropdownMenu.classList.add('hidden', 'opacity-0');
            profileDropdownMenu.classList.remove('opacity-100');
        }
        if (!notificationDropdownMenu.contains(event.target) && !notificationButton.contains(event.target)) {
            notificationDropdownMenu.classList.add('hidden', 'opacity-0');
            notificationDropdownMenu.classList.remove('opacity-100');
        }
    }





    // Event Listeners for profile and notification dropdowns
    profileMenuButton.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevent document click from immediately closing
        closeDropdowns(event); // Close other dropdowns
        toggleDropdown(profileMenuButton, profileDropdownMenu);
    });

    // Notification button opens dropdown and marks as read
    notificationButton.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevent document click from immediately closing
        closeDropdowns(event); // Close other dropdowns
        toggleDropdown(notificationButton, notificationDropdownMenu);
        // When dropdown opens, clear the badge and populate notifications
        if (notificationBadge) { // Check before manipulating
            notificationBadge.classList.add('hidden'); // Optimistic update
            notificationBadge.textContent = '0';
        }
        fetchNewRestaurantNotifications(true); // true to force reload after opening
    });

    document.addEventListener('click', closeDropdowns); // Close dropdowns if clicked outside

    myProfileButton.addEventListener('click', () => {
        showSection('my-profile');
        closeDropdowns(new MouseEvent('click'));
    });

    // Logout functionality now redirects
    logoutButton.addEventListener('click', async () => {
        try {
            console.log('Logging out...');
            const response = await fetch('./php_actions/logout.php', {
                method: 'POST'
            });
            const result = await response.json();
            if (result.success) {
                window.location.href = 'login.php';
            } else {
                // If server-side logout fails, still attempt to redirect
                console.error('Server-side logout failed:', result.message);
                showToast('Logout failed on server, but redirecting now.', 'error');
                setTimeout(() => window.location.href = 'login.php', 1000);
            }
        } catch (error) {
            console.error('Error during logout fetch:', error);
            // Fallback redirect even if the fetch fails
            showToast('Could not connect to server for logout. Redirecting now.', 'error');
            setTimeout(() => window.location.href = 'login.php', 1000);
        }
    });

    // --- Data Fetching Functions ---

    // Fetch Current User Profile for Header and Profile Page
    // --- My Profile Specific Functions ---
    async function fetchCurrentUserProfile() {
        try {
            const response = await fetch('./php_actions/fetch_current_user_profile.php');
            const profile = await response.json();

            console.log('Profile data received:', profile); // Debug logging

            if (profile.error) {
                if (profile.error === 'Not authenticated') {
                    window.location.href = 'login.php';
                }
                return;
            }

            // Update header
            if (profile.full_name) {
                document.querySelector('span.text-gray-700').textContent = `Hi, ${profile.full_name.split(' ')[0]}!`;
            }

            // Update profile image in header if element exists
            const headerProfileImg = document.getElementById('header-profile-image');
            if (headerProfileImg) {
                headerProfileImg.src = profile.profile_img || 'https://placehold.co/40x40/6366F1/FFFFFF?text=SA';
            }

            // Update profile form fields
            if (profile.full_name) {
                profileFullNameInput.value = profile.full_name;
            }
            if (profile.email) {
                profileEmailInput.value = profile.email;
            }
            if (profile.username) {
                profileUsernameInput.value = profile.username;
            }

            // Update profile image preview
            if (profile.profile_img) {
                profileImagePreview.src = profile.profile_img;
            } else {
                profileImagePreview.src = 'https://placehold.co/100x100/E2E8F0/4A5568?text=Me';
            }

        } catch (error) {
            console.error('Failed to fetch user profile:', error);
        }
    }

    // --- FETCH ACTIVITY LOG (UPDATED) ---
    async function fetchAllActivityLog(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = '<p class="text-gray-500">Loading activity...</p>';
        try {
            const response = await fetch('./php_actions/fetch_activity_log.php');
            const logs = await response.json();
            if (logs.error) {
                container.innerHTML = `<p class="text-red-500">${logs.error}</p>`;
                return;
            }
            container.innerHTML = ''; // Clear loading text
            if (logs.length === 0) {
                container.innerHTML = '<p class="text-gray-500">No recent activity found.</p>';
                return;
            }
            logs.forEach(log => {
                const logEntry = `
    <div class="flex items-start">
        <div class="bg-indigo-100 p-2 rounded-full mr-3">
            <i data-lucide="check-square" class="w-5 h-5 text-indigo-600"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-800">${log.action_type}</p>
            <p class="text-sm text-gray-600">${log.action_description || ''}</p>
            <p class="text-xs text-gray-400 mt-1">${new Date(log.timestamp).toLocaleString()}</p>
        </div>
    </div>
    `;
                container.insertAdjacentHTML('beforeend', logEntry);
            });
            lucide.createIcons(); // Re-render icons
        } catch (error) {
            console.error("Failed to fetch activity log:", error);
            container.innerHTML = '<p class="text-red-500">Could not load activity.</p>';
        }
    }


    // Fetch User Activity Log
    async function fetchActivityLog() {
        activityLogContainer.innerHTML = '<p class="text-gray-500">Loading activity...</p>';
        try {
            const response = await fetch('./php_actions/fetch_user_activity_log.php');
            const logs = await response.json();
            if (logs.error) {
                activityLogContainer.innerHTML = `<p class="text-red-500">${logs.error}</p>`;
                return;
            }
            activityLogContainer.innerHTML = ''; // Clear loading text
            if (logs.length === 0) {
                activityLogContainer.innerHTML = '<p class="text-gray-500">No recent activity found.</p>';
                return;
            }
            logs.forEach(log => {
                const logEntry = `
    <div class="flex items-start">
        <div class="bg-indigo-100 p-2 rounded-full mr-3">
            <i data-lucide="check-square" class="w-5 h-5 text-indigo-600"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-800">${log.action_type}</p>
            <p class="text-sm text-gray-600">${log.action_description || ''}</p>
            <p class="text-xs text-gray-400 mt-1">${new Date(log.timestamp).toLocaleString()}</p>
        </div>
    </div>
    `;
                activityLogContainer.insertAdjacentHTML('beforeend', logEntry);
            });
            lucide.createIcons(); // Re-render icons
        } catch (error) {
            console.error("Failed to fetch activity log:", error);
            activityLogContainer.innerHTML = '<p class="text-red-500">Could not load activity.</p>';
        }
    }

    // Fetch Dashboard Stats
    async function fetchDashboardStats() {
        try {
            const response = await fetch('./php_actions/fetch_super_admin_stats.php');
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const stats = await response.json();
            if (stats) {
                if (totalRestaurantsStat) totalRestaurantsStat.textContent = stats.total_restaurants || 0;
                if (totalCustomersStat) totalCustomersStat.textContent = stats.total_customers || 0;
                if (totalOrdersStat) totalOrdersStat.textContent = stats.total_orders || 0;
                if (pendingRestaurantsStat) pendingRestaurantsStat.textContent = stats.pending_restaurants || 0;
                if (approvedRestaurantsStat) approvedRestaurantsStat.textContent = stats.approved_restaurants || 0;
                if (rejectedRestaurantsStat) rejectedRestaurantsStat.textContent = stats.rejected_restaurants || 0;
                // Update notification badge
                if (stats.pending_restaurants > 0) {
                    if (notificationBadge) notificationBadge.textContent = stats.pending_restaurants;
                    if (notificationBadge) notificationBadge.classList.remove('hidden');
                } else {
                    if (notificationBadge) notificationBadge.classList.add('hidden');
                }
            }
        } catch (error) {
            console.error('Error fetching dashboard stats:', error);
        }
    }

    /**
     * Renders customer data into the table.
     * @param {Array} customersToDisplay - The array of customer objects to render.
*/
    function renderCustomersTable(customersToDisplay) {
        if (!customersTableBody) {
            console.error("Error: customersTableBody not found!");
            return;
        }
        customersTableBody.innerHTML = ''; // Clear existing rows
        if (customersToDisplay.length === 0) {
            customersTableBody.innerHTML = '<tr><td colspan="5" class="px-5 py-5 text-center text-gray-500">No customers found.</td></tr>';
            return;
        }

        customersToDisplay.forEach(customer => {
            const row = `
    <tr class="border-b border-gray-200 hover:bg-gray-50">
        <td class="px-5 py-5 text-sm">${customer.id}</td>
        <td class="px-5 py-5 text-sm"><span class="font-bold">${customer.full_name}</td>
        <td class="px-5 py-5 text-sm">${customer.email}</td>
        <td class="px-5 py-5 text-sm">${customer.phone}</td>
        <td class="px-5 py-5 text-sm">
            <button class="text-blue-600 hover:text-blue-900 font-medium mr-3 view-customer-btn" data-id="${customer.id}">More Info</button>
            <button class="text-yellow-600 hover:text-yellow-900 font-medium mr-3 edit-customer-btn" data-id="${customer.id}">Edit</button>
            <button class="text-red-600 hover:text-red-900 font-medium delete-customer-btn" data-id="${customer.id}">Delete</button>
        </td>
    </tr>
    `;
            customersTableBody.insertAdjacentHTML('beforeend', row);
        });

        // Add event listeners to newly created buttons
        customersTableBody.querySelectorAll('.view-customer-btn').forEach(button => {
            button.addEventListener('click', (e) => fetchCustomerDetails(e.target.dataset.id, 'view'));
        });
        customersTableBody.querySelectorAll('.edit-customer-btn').forEach(button => {
            button.addEventListener('click', (e) => fetchCustomerDetails(e.target.dataset.id, 'edit'));
        });
        customersTableBody.querySelectorAll('.delete-customer-btn').forEach(button => {
            button.addEventListener('click', async (e) => {
                const customerId = e.target.dataset.id;
                if (confirm('Are you sure you want to delete this customer?')) {
                    try {
                        const response = await fetch('./php_actions/delete_customer.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id: customerId
                            })
                        });
                        const result = await response.json();
                        if (result.success) {
                            showToast(result.message, 'success');
                            fetchAllCustomers();
                            fetchDashboardStats();
                        } else {
                            showToast(result.message || 'Failed to delete customer.', 'error');
                        }
                    } catch (error) {
                        console.error('Error deleting customer:', error);
                        showToast('An error occurred during deletion.', 'error');
                    }
                }
            });
        });
    }

    // Fetch All Customers and store them
    async function fetchAllCustomers() {
        if (!customersTableBody) return;
        customersTableBody.innerHTML = '<tr><td colspan="5" class="px-5 py-5 text-center text-gray-500">Loading customers...</td></tr>';
        try {
            const response = await fetch('./php_actions/fetch_all_customers.php');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const customers = await response.json();
            if (!Array.isArray(customers)) throw new Error('Unexpected data format from server.');
            allCustomers = customers;
            renderCustomersTable(allCustomers);
        } catch (error) {
            console.error('Error fetching all customers:', error);
            customersTableBody.innerHTML = '<tr><td colspan="5" class="px-5 py-5 text-center text-red-500">Failed to load customers.</td></tr>';
        }
    }

    // Customer Search Functionality
    if (customerSearchInput) {
        customerSearchInput.addEventListener('input', () => {
            const searchTerm = customerSearchInput.value.toLowerCase().trim();
            const filteredCustomers = allCustomers.filter(customer => {
                return (
                    (customer.full_name && customer.full_name.toLowerCase().includes(searchTerm)) ||
                    (customer.email && customer.email.toLowerCase().includes(searchTerm)) ||
                    (customer.phone && customer.phone.toLowerCase().includes(searchTerm)) ||
                    (customer.id && String(customer.id).includes(searchTerm))
                );
            });
            renderCustomersTable(filteredCustomers);
        });
    }

    // Fetch Customer Details for Modal (View/Edit)
    // --- FETCH CUSTOMER DETAILS (MODIFIED) ---
    async function fetchCustomerDetails(id, mode) {
        if (!customerDetailsModal) return;
        // Reset modal state
        customerDetailsView.classList.add('hidden');
        customerForm.classList.add('hidden');
        deleteCustomerBtn.classList.add('hidden');
        editCustomerBtnModal.classList.add('hidden');
        saveCustomerBtn.classList.add('hidden');
        cancelCustomerBtn.classList.remove('hidden');
        customerModalLoading.classList.remove('hidden');
        openModal('customer-details-modal');

        try {
            const response = await fetch(`./php_actions/fetch_customer_details.php?id=${id}`);
            if (!response.ok) throw new Error(`Server responded with status ${response.status}.`);
            const customer = await response.json();
            if (!customer || customer.error) throw new Error(customer.error || 'No customer data received.');

            customerModalLoading.classList.add('hidden');

            if (mode === 'view') {
                customerModalTitle.textContent = 'Customer Details';
                customerDetailsView.innerHTML = `
    <p><strong>ID:</strong> ${customer.id}</p>
    <p><strong>Full Name:</strong> ${customer.full_name || 'N/A'}</p>
    <p><strong>Email:</strong> ${customer.email || 'N/A'}</p>
    <p><strong>Phone:</strong> ${customer.phone || 'N/A'}</p>
    <p><strong>Address:</strong> ${customer.address || 'N/A'}</p>
    <p><strong>Status:</strong> <span class="${customer.status == 1 ? 'text-green-600' : 'text-yellow-600'}">${customer.status_text}</span></p>
    <p><strong>Joined On:</strong> ${customer.joined_on_formatted || 'N/A'}</p>
    <p><strong>Total Orders:</strong> ${customer.total_orders || 0}</p>
    <p><strong>Total Spent:</strong> ₹${(parseFloat(customer.total_spent) || 0).toFixed(2)}</p>
    `;
                customerDetailsView.classList.remove('hidden');
                editCustomerBtnModal.classList.remove('hidden');
                deleteCustomerBtn.classList.remove('hidden');
                editCustomerBtnModal.dataset.id = id;
                deleteCustomerBtn.dataset.id = id;
            } else if (mode === 'edit') {
                customerModalTitle.textContent = 'Edit Customer';
                customerIdInput.value = customer.id;
                customerFullNameInput.value = customer.full_name || '';
                customerEmailInput.value = customer.email || '';
                customerPhoneInput.value = customer.phone || '';
                customerAddressInput.value = customer.address || '';
                customerStatusSelect.value = customer.status;
                customerForm.classList.remove('hidden');
                saveCustomerBtn.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Error fetching customer details:', error);
            customerModalLoading.innerHTML = `<p class="text-red-500">${error.message}</p>`;
        }
    }

    // Handle Save Customer (Edit)
    if (saveCustomerBtn) {
        saveCustomerBtn.addEventListener('click', async () => {
            const formData = new FormData(customerForm);
            const customerData = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('./php_actions/update_customer.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(customerData)
                });
                const result = await response.json();
                if (result.success) {
                    showToast('Customer updated successfully!', 'success');
                    closeModal('customer-details-modal');
                    fetchAllCustomers();
                    fetchDashboardStats();
                } else {
                    showToast(`Error updating customer: ${result.message || 'Unknown error'}`, 'error');
                }
            } catch (error) {
                console.error('Error updating customer:', error);
                showToast(`An error occurred: ${error.message}`, 'error');
            }
        });
    }

    // Handle Edit Customer (from modal view)
    if (editCustomerBtnModal) {
        editCustomerBtnModal.addEventListener('click', (e) => {
            fetchCustomerDetails(e.target.dataset.id, 'edit');
        });
    }

    // START: ADDED FUNCTIONALITY
    // Handle Delete Customer (from modal view)
    if (deleteCustomerBtn) {
        deleteCustomerBtn.addEventListener('click', async (e) => {
            const customerId = e.target.dataset.id;
            if (confirm('Are you sure you want to delete this customer?')) {
                try {
                    const response = await fetch('./php_actions/delete_customer.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: customerId
                        })
                    });
                    const result = await response.json();
                    if (result.success) {
                        showToast(result.message, 'success');
                        closeModal('customer-details-modal');
                        fetchAllCustomers();
                        fetchDashboardStats();
                    } else {
                        showToast(result.message || 'Failed to delete customer.', 'error');
                    }
                } catch (error) {
                    console.error('Error deleting customer from modal:', error);
                    showToast('An error occurred during deletion.', 'error');
                }
            }
        });
    }
    // END: ADDED FUNCTIONALITY


    /**
     * Renders restaurant data into the table.
     * @param {Array} restaurantsToDisplay - The array of restaurant objects to render.
*/
    function renderRestaurantsTable(restaurantsToDisplay) {
        if (!restaurantsTableBody) return;
        restaurantsTableBody.innerHTML = '';
        if (restaurantsToDisplay.length === 0) {
            restaurantsTableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-5 text-center text-gray-500">No restaurants found.</td></tr>';
            return;
        }

        restaurantsToDisplay.forEach(restaurant => {
            const statusText = (restaurant.status == 1) ? 'Approved' : ((restaurant.status == 0) ? 'Pending' : 'Rejected');
            const statusColor = (restaurant.status == 1) ? 'bg-green-200 text-green-900' : ((restaurant.status == 0) ? 'bg-yellow-200 text-yellow-900' : 'bg-red-200 text-red-900');
            const row = `
    <tr class="border-b border-gray-200 hover:bg-gray-50">
        <td class="px-5 py-5 text-sm">${restaurant.id}</td>
        <td class="px-5 py-5 text-sm"><span class="font-bold">${restaurant.restaurant_name}</span></td>
        <td class="px-5 py-5 text-sm">${restaurant.owner_name}</td>
        <td class="px-5 py-5 text-sm">${restaurant.email}</td>
        <td class="px-5 py-5 text-sm">
            <span class="relative inline-block px-3 py-1 font-semibold leading-tight rounded-full ${statusColor}">${statusText}</span>
        </td>
        <td class="px-5 py-5 text-sm">
            <button class="text-blue-600 hover:text-blue-900 font-medium mr-3 view-restaurant-btn" data-id="${restaurant.id}">More Info</button>
            <button class="text-yellow-600 hover:text-yellow-900 font-medium mr-3 edit-restaurant-btn" data-id="${restaurant.id}">Edit</button>
            <button class="text-red-600 hover:text-red-900 font-medium delete-restaurant-btn" data-id="${restaurant.id}">Delete</button>
        </td>
    </tr>
    `;
            restaurantsTableBody.insertAdjacentHTML('beforeend', row);
        });

        restaurantsTableBody.querySelectorAll('.view-restaurant-btn').forEach(button => {
            button.addEventListener('click', (e) => fetchRestaurantDetails(e.target.dataset.id, 'view'));
        });
        restaurantsTableBody.querySelectorAll('.edit-restaurant-btn').forEach(button => {
            button.addEventListener('click', (e) => fetchRestaurantDetails(e.target.dataset.id, 'edit'));
        });
        restaurantsTableBody.querySelectorAll('.delete-restaurant-btn').forEach(button => {
            button.addEventListener('click', async (e) => {
                const restaurantId = e.target.dataset.id;
                if (confirm('Are you sure you want to delete this restaurant?')) {
                    try {
                        const response = await fetch('./php_actions/delete_restaurant.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id: restaurantId
                            })
                        });
                        const result = await response.json();
                        if (result.success) {
                            showToast(result.message, 'success');
                            fetchAllRestaurants();
                            fetchDashboardStats();
                        } else {
                            showToast(result.message || 'Failed to delete restaurant.', 'error');
                        }
                    } catch (error) {
                        console.error('Error deleting restaurant:', error);
                        showToast('An error occurred during deletion.', 'error');
                    }
                }
            });
        });
    }

    // Function to apply search and status filters for restaurants
    function applyRestaurantFilters() {
        const searchTerm = restaurantSearchInput.value.toLowerCase().trim();
        const selectedStatus = restaurantStatusFilter.value;

        let filteredRestaurants = allRestaurants.filter(restaurant => {
            const isActive = restaurant.active_status == 1;
            const matchesSearch = (
                (restaurant.restaurant_name && restaurant.restaurant_name.toLowerCase().includes(searchTerm)) ||
                (restaurant.owner_name && restaurant.owner_name.toLowerCase().includes(searchTerm)) ||
                (restaurant.email && restaurant.email.toLowerCase().includes(searchTerm)) ||
                (restaurant.id && String(restaurant.id).includes(searchTerm))
            );
            const matchesStatus = (selectedStatus === 'all' || String(restaurant.status) === selectedStatus);
            return matchesSearch && matchesStatus && isActive;
        });

        renderRestaurantsTable(filteredRestaurants);
    }

    // Fetch All Restaurants and store them
    async function fetchAllRestaurants() {
        if (!restaurantsTableBody) return;
        restaurantsTableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-5 text-center text-gray-500">Loading restaurants...</td></tr>';
        try {
            const response = await fetch('./php_actions/fetch_all_restaurants.php');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const restaurants = await response.json();
            if (!Array.isArray(restaurants)) throw new Error('Unexpected data format from server.');
            allRestaurants = restaurants;
            applyRestaurantFilters();
        } catch (error) {
            console.error('Error fetching restaurants:', error);
            restaurantsTableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-5 text-center text-red-500">Failed to load restaurants.</td></tr>';
        }
    }

    // Restaurant Search and Filter Event Listeners
    if (restaurantSearchInput) restaurantSearchInput.addEventListener('input', applyRestaurantFilters);
    if (restaurantStatusFilter) restaurantStatusFilter.addEventListener('change', applyRestaurantFilters);

    // Fetch Restaurant Details for Modal (View/Edit)
    async function fetchRestaurantDetails(id, mode) {
        if (!restaurantDetailsModal) return;
        // Reset modal state
        restaurantDetailsView.classList.add('hidden');
        restaurantForm.classList.add('hidden');
        deleteRestaurantBtn.classList.add('hidden');
        editRestaurantBtnModal.classList.add('hidden');
        approveRestaurantBtn.classList.add('hidden');
        saveRestaurantBtn.classList.add('hidden');
        cancelRestaurantBtn.classList.remove('hidden');
        restaurantModalLoading.classList.remove('hidden');
        openModal('restaurant-details-modal');
        try {
            const response = await fetch(`./php_actions/fetch_restaurant_details.php?id=${id}`);
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const restaurant = await response.json();
            if (restaurant) {
                restaurantModalLoading.classList.add('hidden');
                if (mode === 'view') {
                    restaurantModalTitle.textContent = 'Restaurant Details';
                    restaurantDetailsView.innerHTML = `
    <p><strong>ID:</strong> ${restaurant.id}</p>
    <p><strong>Restaurant Name:</strong> ${restaurant.restaurant_name}</p>
    <p><strong>Owner Name:</strong> ${restaurant.owner_name}</p>
    <p><strong>Email:</strong> ${restaurant.email}</p>
    <p><strong>Phone:</strong> ${restaurant.phone}</p>
    <p><strong>Location:</strong> ${restaurant.location || 'N/A'}</p>
    <p><strong>PAN No:</strong> ${restaurant.pan_no || 'N/A'}</p>
    <p><strong>PAN Image:</strong> ${restaurant.pan_image ? `<a href="${restaurant.pan_image}" target="_blank" class="text-blue-600 hover:underline">View Image</a>` : 'N/A'}</p>
    <p><strong>Status:</strong> ${restaurant.status_text}</p>
    <p><strong>Created At:</strong> ${restaurant.created_at}</p>
    <p><strong>Active Status:</strong> ${restaurant.active_status_text || 'N/A'}</p>
    `;
                    restaurantDetailsView.classList.remove('hidden');
                    editRestaurantBtnModal.classList.remove('hidden');
                    deleteRestaurantBtn.classList.remove('hidden');
                    editRestaurantBtnModal.dataset.id = id;
                    deleteRestaurantBtn.dataset.id = id;
                    if (restaurant.status == 0 && restaurant.active_status == 1) {
                        approveRestaurantBtn.classList.remove('hidden');
                        approveRestaurantBtn.dataset.id = id;
                    }
                } else if (mode === 'edit') {
                    restaurantModalTitle.textContent = 'Edit Restaurant';
                    restaurantIdInput.value = restaurant.id;
                    restaurantOwnerNameInput.value = restaurant.owner_name || '';
                    restaurantNameInput.value = restaurant.restaurant_name || '';
                    restaurantEmailInput.value = restaurant.email || '';
                    restaurantPhoneInput.value = restaurant.phone || '';
                    restaurantLocationInput.value = restaurant.location || '';
                    restaurantPanNoInput.value = restaurant.pan_no || '';
                    restaurantStatusSelect.value = restaurant.status;
                    restaurantForm.classList.remove('hidden');
                    saveRestaurantBtn.classList.remove('hidden');
                    saveRestaurantBtn.dataset.id = id;
                }
            } else {
                throw new Error("Restaurant not found.");
            }
        } catch (error) {
            console.error('Error fetching restaurant details:', error);
            restaurantModalLoading.innerHTML = `<p class="text-red-500">${error.message}</p>`;
        }
    }

    // Handle Save Restaurant (Edit)
    if (saveRestaurantBtn) {
        saveRestaurantBtn.addEventListener('click', async () => {
            const formData = new FormData(restaurantForm);
            const restaurantData = Object.fromEntries(formData.entries());
            try {
                const response = await fetch('./php_actions/update_restaurant.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(restaurantData)
                });
                const result = await response.json();
                if (result.success) {
                    showToast('Restaurant updated successfully!', 'success');
                    closeModal('restaurant-details-modal');
                    fetchAllRestaurants();
                    fetchDashboardStats();
                } else {
                    showToast(`Error updating restaurant: ${result.message || 'Unknown error'}`, 'error');
                }
            } catch (error) {
                console.error('Error updating restaurant:', error);
                showToast(`An error occurred: ${error.message}`, 'error');
            }
        });
    }

    // Handle Approve Restaurant (from details modal)
    if (approveRestaurantBtn) {
        approveRestaurantBtn.addEventListener('click', (e) => {
            const restaurantId = e.target.dataset.id;
            // Simply open the dedicated approval modal
            openRestaurantApprovalModal(restaurantId);
            closeModal('restaurant-details-modal'); // Close the details modal
        });
    }

    // Handle Edit Restaurant (from modal view)
    if (editRestaurantBtnModal) {
        editRestaurantBtnModal.addEventListener('click', (e) => {
            fetchRestaurantDetails(e.target.dataset.id, 'edit');
        });
    }

    // START: ADDED FUNCTIONALITY
    // Handle Delete Restaurant (from modal view)
    if (deleteRestaurantBtn) {
        deleteRestaurantBtn.addEventListener('click', async (e) => {
            const restaurantId = e.target.dataset.id;
            if (confirm('Are you sure you want to delete this restaurant?')) {
                try {
                    const response = await fetch('./php_actions/delete_restaurant.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: restaurantId
                        })
                    });
                    const result = await response.json();
                    if (result.success) {
                        showToast(result.message, 'success');
                        closeModal('restaurant-details-modal');
                        fetchAllRestaurants();
                        fetchDashboardStats();
                    } else {
                        showToast(result.message || 'Failed to delete restaurant.', 'error');
                    }
                } catch (error) {
                    console.error('Error deleting restaurant from modal:', error);
                    showToast('An error occurred during deletion.', 'error');
                }
            }
        });
    }
    // END: ADDED FUNCTIONALITY

    // Fetch New Restaurant Notifications
    async function fetchNewRestaurantNotifications(forceReload = false) {
        if (!forceReload && notificationDropdownMenu.classList.contains('hidden')) return;
        if (!notificationList) return;
        notificationList.innerHTML = '<div class="px-4 py-2 text-sm text-gray-500">Loading...</div>';
        try {
            const response = await fetch('./php_actions/fetch_new_restaurant_notifications.php');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const notifications = await response.json();

            notificationList.innerHTML = '';

            if (notifications.length === 0) {
                notificationList.innerHTML = '<div class="px-4 py-2 text-sm text-gray-500">No new approval requests.</div>';
                notificationBadge.classList.add('hidden');
                notificationBadge.textContent = '0';
                return;
            }

            const fragment = document.createDocumentFragment();
            notifications.forEach(notif => {
                const listItem = document.createElement('a');
                listItem.href = "#";
                listItem.className = "block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150";
                listItem.innerHTML = `
    <span class="font-semibold">${notif.restaurant_name}</span> needs approval.
    <span class="block text-xs text-gray-500">${new Date(notif.created_at).toLocaleString()}</span>
    `;
                listItem.addEventListener('click', (event) => {
                    event.preventDefault();
                    openRestaurantApprovalModal(notif.id);
                    closeDropdowns(event);
                });
                fragment.appendChild(listItem);
            });
            notificationList.appendChild(fragment);

            notificationBadge.textContent = notifications.length;
            notificationBadge.classList.remove('hidden');

        } catch (error) {
            console.error('Error fetching notifications:', error);
            notificationList.innerHTML = '<div class="px-4 py-2 text-sm text-red-500">Failed to load.</div>';
            notificationBadge.classList.add('hidden');
        }
    }

    // Function to open the dedicated Restaurant Approval Modal
    async function openRestaurantApprovalModal(id) {
        if (!restaurantApprovalModal) return;
        // Reset modal state
        approvalDetailsView.classList.add('hidden');
        rejectApprovalBtn.classList.add('hidden');
        approveApprovalBtn.classList.add('hidden');
        approvalModalLoading.classList.remove('hidden');
        openModal('restaurant-approval-modal');

        try {
            const response = await fetch(`./php_actions/fetch_restaurant_details.php?id=${id}`);
            if (!response.ok) throw new Error(`Server responded with status ${response.status}.`);
            const restaurant = await response.json();
            if (!restaurant || restaurant.error) throw new Error(restaurant.error || 'No restaurant data received.');

            approvalModalLoading.classList.add('hidden');
            approvalModalTitle.textContent = 'Review Restaurant Application';

            approvalDetailsView.innerHTML = `
    <p><strong>ID:</strong> ${restaurant.id}</p>
    <p><strong>Restaurant Name:</strong> ${restaurant.restaurant_name}</p>
    <p><strong>Owner Name:</strong> ${restaurant.owner_name}</p>
    <p><strong>Email:</strong> ${restaurant.email}</p>
    <p><strong>Phone:</strong> ${restaurant.phone}</p>
    <p><strong>Location:</strong> ${restaurant.location || 'N/A'}</p>
    <p><strong>PAN No:</strong> ${restaurant.pan_no || 'N/A'}</p>
    <p><strong>PAN Image:</strong> ${restaurant.pan_image ? `<a href="${restaurant.pan_image}" target="_blank" class="text-blue-600 hover:underline">View Image</a>` : 'N/A'}</p>
    <p><strong>Current Status:</strong> <span class="${restaurant.status == 0 ? 'text-yellow-600' : 'text-gray-600'}">${restaurant.status_text}</span></p>
    <p><strong>Created At:</strong> ${restaurant.created_at || 'N/A'}</p>
    `;
            approvalDetailsView.classList.remove('hidden');

            if (restaurant.status == 0 && restaurant.active_status == 1) {
                rejectApprovalBtn.classList.remove('hidden');
                approveApprovalBtn.classList.remove('hidden');
                rejectApprovalBtn.dataset.id = id;
                approveApprovalBtn.dataset.id = id;
            } else {
                approvalDetailsView.innerHTML += `<p class="mt-4 text-center text-gray-500 font-semibold">This application has already been processed.</p>`;
            }

        } catch (error) {
            console.error('Error in openRestaurantApprovalModal:', error);
            approvalModalLoading.innerHTML = `<p class="text-red-500">${error.message}</p>`;
        }
    }

    // Handle Approve Restaurant button click in approval modal
    if (approveApprovalBtn) {
        approveApprovalBtn.addEventListener('click', async (e) => {
            const restaurantId = e.target.dataset.id;
            if (confirm('Confirm approval for this restaurant?')) {
                try {
                    const response = await fetch('./php_actions/approve_restaurant.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: restaurantId
                        })
                    });
                    const result = await response.json();
                    if (result.success) {
                        showToast(result.message, 'success');
                        closeModal('restaurant-approval-modal');
                        fetchAllRestaurants();
                        fetchDashboardStats();
                        fetchNewRestaurantNotifications(true);
                    } else {
                        showToast(result.message || 'Failed to approve restaurant.', 'error');
                    }
                } catch (error) {
                    console.error('Error approving restaurant:', error);
                    showToast('An error occurred during approval.', 'error');
                }
            }
        });
    }

    // Handle Reject Restaurant button click in approval modal
    if (rejectApprovalBtn) {
        rejectApprovalBtn.addEventListener('click', async (e) => {
            const restaurantId = e.target.dataset.id;
            if (confirm('Confirm rejection for this restaurant?')) {
                try {
                    const response = await fetch('./php_actions/reject_restaurant.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: restaurantId
                        })
                    });
                    const result = await response.json();
                    if (result.success) {
                        showToast(result.message, 'success');
                        closeModal('restaurant-approval-modal');
                        fetchAllRestaurants();
                        fetchDashboardStats();
                        fetchNewRestaurantNotifications(true);
                    } else {
                        showToast(result.message || 'Failed to reject restaurant.', 'error');
                    }
                } catch (error) {
                    console.error('Error rejecting restaurant:', error);
                    showToast('An error occurred during rejection.', 'error');
                }
            }
        });
    }


    // --- Admin Management ---
    async function fetchAllAdmins() {
        if (!adminsTableBody) return;
        adminsTableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-5 text-center text-gray-500">Loading admins...</td></tr>';
        try {
            const response = await fetch('./php_actions/fetch_super_admins.php');
            const admins = await response.json();
            if (admins.error) throw new Error(admins.error);
            allAdmins = admins;
            renderAdminsTable(allAdmins);
        } catch (error) {
            console.error('Error fetching admins:', error);
            adminsTableBody.innerHTML = `<tr><td colspan="6" class="px-5 py-5 text-center text-red-500">Failed to load admins.</td></tr>`;
        }
    }

    function renderAdminsTable(admins) {
        if (!adminsTableBody) return;
        adminsTableBody.innerHTML = '';
        if (admins.length === 0) {
            adminsTableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-5 text-center text-gray-500">No active admins found.</td></tr>';
            return;
        }
        admins.forEach(admin => {
            const statusText = admin.status == 1 ? 'Active' : 'Inactive';
            const statusColor = admin.status == 1 ? 'bg-green-200 text-green-900' : 'bg-red-200 text-red-900';
            const row = `
    <tr class="border-b border-gray-200 hover:bg-gray-50">
        <td class="px-5 py-5 text-sm">${admin.id}</td>
        <td class="px-5 py-5 text-sm">${admin.full_name}</td>
        <td class="px-5 py-5 text-sm font-mono">${admin.username}</td>
        <td class="px-5 py-5 text-sm">${admin.email}</td>
        <td class="px-5 py-5 text-sm">
            <span class="relative inline-block px-3 py-1 font-semibold leading-tight rounded-full ${statusColor}">${statusText}</span>
        </td>
        <td class="px-5 py-5 text-sm">
            <button class="text-yellow-600 hover:text-yellow-900 font-medium mr-3 edit-admin-btn" data-id="${admin.id}">Edit</button>
            <button class="text-red-600 hover:text-red-900 font-medium delete-admin-btn" data-id="${admin.id}">Deactivate</button>
        </td>
    </tr>`;
            adminsTableBody.insertAdjacentHTML('beforeend', row);
        });
        adminsTableBody.querySelectorAll('.edit-admin-btn').forEach(b => b.addEventListener('click', (e) => openAdminEditModal(e.target.dataset.id)));
        adminsTableBody.querySelectorAll('.delete-admin-btn').forEach(b => b.addEventListener('click', (e) => softDeleteAdmin(e.target.dataset.id)));
    }

    addAdminForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const adminData = Object.fromEntries(new FormData(addAdminForm).entries());
        const result = await postData('./php_actions/add_super_admin.php', adminData);
        showToast(result.message, result.success ? 'success' : 'error');
        if (result.success) {
            addAdminForm.reset();
            if (document.getElementById('admins-content').offsetParent !== null) fetchAllAdmins();
        }
    });

    function openAdminEditModal(adminId) {
        const adminData = allAdmins.find(admin => admin.id == adminId);
        if (!adminData) return showToast('Could not find admin data.', 'error');
        document.getElementById('editAdminId').value = adminData.id;
        document.getElementById('editAdminUserId').value = adminData.user_id;
        document.getElementById('editAdminFullName').value = adminData.full_name;
        document.getElementById('editAdminUsername').value = adminData.username;
        document.getElementById('editAdminEmail').value = adminData.email;
        document.getElementById('editAdminPassword').value = '';
        openModal('admin-edit-modal');
    }

    saveAdminChangesBtn.addEventListener('click', async () => {
        const adminData = Object.fromEntries(new FormData(adminEditForm).entries());
        if (!adminData.password) delete adminData.password;
        const result = await postData('./php_actions/update_super_admin.php', adminData);
        showToast(result.message, result.success ? 'success' : 'error');
        if (result.success) {
            closeModal('admin-edit-modal');
            fetchAllAdmins();
        }
    });

    async function softDeleteAdmin(adminId) {
        if (confirm('Are you sure you want to deactivate this admin?')) {
            const result = await postData('./php_actions/delete_super_admin.php', {
                id: adminId
            });
            showToast(result.message, result.success ? 'success' : 'error');
            if (result.success) fetchAllAdmins();
        }
    }

    // --- Settings Page Logic ---
    let originalBrandInfo = {};

    async function loadAndDisplayBrandInfo() {
        try {
            const response = await fetch('./php_actions/fetch_brand_settings.php');
            if (!response.ok) {
                throw new Error(`HTTP Error! Status: ${response.status}`);
            }
            const settings = await response.json();

            if (settings && !settings.error) {
                // Update Header
                if (headerBrandLogo) {
                    headerBrandLogo.src = settings.brand_logo || 'https://placehold.co/32x32/E2E8F0/4A5568?text=FD';
                }
                if (headerBrandName) {
                    headerBrandName.textContent = settings.brand_name || 'FoodHub';
                }

                // Update Settings Form
                brandNameInput.value = settings.brand_name || 'FoodHub';
                contactPhoneInput.value = settings.contact_phone || '+977-9800000000';
                contactEmailInput.value = settings.contact_email || 'info@example.com';
                officeAddressInput.value = settings.office_address || '';
                if (settings.brand_logo) {
                    brandLogoPreview.src = settings.brand_logo;
                } else {
                    brandLogoPreview.src = 'https://placehold.co/100x100/E2E8F0/4A5568?text=Logo';
                }
            } else {
                throw new Error(settings.error || 'Failed to parse brand settings.');
            }
        } catch (error) {
            console.error("Error fetching brand settings:", error);
            // Do not alert on initial page load to avoid being intrusive
        }
    }


    function toggleBrandInfoEdit(isEditing) {
        brandInfoInputs.forEach(input => {
            input.disabled = !isEditing;
            input.classList.toggle('bg-gray-100', !isEditing);
        });
        brandLogoUploadContainer.classList.toggle('hidden', !isEditing);
        editBrandInfoBtn.classList.toggle('hidden', isEditing);
        saveBrandInfoBtn.classList.toggle('hidden', !isEditing);
        cancelBrandInfoBtn.classList.toggle('hidden', !isEditing);
    }

    editBrandInfoBtn.addEventListener('click', () => {
        originalBrandInfo = {
            name: brandNameInput.value,
            phone: contactPhoneInput.value,
            email: contactEmailInput.value,
            address: officeAddressInput.value,
            logo: brandLogoPreview.src
        };
        toggleBrandInfoEdit(true);
    });

    cancelBrandInfoBtn.addEventListener('click', () => {
        brandNameInput.value = originalBrandInfo.name;
        contactPhoneInput.value = originalBrandInfo.phone;
        contactEmailInput.value = originalBrandInfo.email;
        officeAddressInput.value = originalBrandInfo.address;
        brandLogoPreview.src = originalBrandInfo.logo;
        // Reset the file input if the user had selected a new file
        brandLogoInput.value = "";
        toggleBrandInfoEdit(false);
    });

    brandLogoInput.addEventListener('change', () => {
        const file = brandLogoInput.files[0];
        if (file) {
            // Display a preview of the new logo
            brandLogoPreview.src = URL.createObjectURL(file);
        }
    });

    saveBrandInfoBtn.addEventListener('click', async () => {
        const formData = new FormData(brandInfoForm);
        const result = await postData('./php_actions/update_brand_settings.php', formData);
        showToast(result.message, result.success ? 'success' : 'error');
        if (result.success) {
            toggleBrandInfoEdit(false);
            loadAndDisplayBrandInfo();
        }
    });

    /**
     * Toggles the edit mode for the personal profile information card.
     * @param {boolean} isEditing - True to enter edit mode, false to exit.
*/
    function toggleProfileInfoEdit(isEditing) {
        // Enable/disable Full Name and Email inputs
        profileInfoInputs.forEach(input => {
            input.disabled = !isEditing;
            input.classList.toggle('bg-gray-100', !isEditing);
        });

        // Show/hide the photo upload section
        profileImageUploadContainer.classList.toggle('hidden', !isEditing);

        // Toggle button visibility
        editProfileInfoBtn.classList.toggle('hidden', isEditing);
        saveProfileInfoBtn.classList.toggle('hidden', !isEditing);
        cancelProfileInfoBtn.classList.toggle('hidden', !isEditing);
    }

    // Event listener for the "Edit" button on the profile card
    editProfileInfoBtn.addEventListener('click', () => {
        // Store the current values in case of cancellation
        originalProfileInfo = {
            fullName: profileFullNameInput.value,
            email: profileEmailInput.value,
            username: profileUsernameInput.value,
            imageSrc: profileImagePreview.src
        };
        toggleProfileInfoEdit(true);
    });

    // Event listener for the "Cancel" button on the profile card
    cancelProfileInfoBtn.addEventListener('click', () => {
        // Restore the original values
        profileFullNameInput.value = originalProfileInfo.fullName;
        profileEmailInput.value = originalProfileInfo.email;
        profileUsernameInput.value = originalProfileInfo.username;
        profileImagePreview.src = originalProfileInfo.imageSrc;
        profileImageInput.value = ""; // Clear any selected file
        toggleProfileInfoEdit(false);
    });

    // Event listener for the "Save Changes" button on the profile card
    saveProfileInfoBtn.addEventListener('click', async () => {
        const formData = new FormData(profileInfoForm);
        const result = await postData('./php_actions/update_user_profile.php', formData);
        showToast(result.message, result.success ? 'success' : 'error');
        if (result.success) {
            await fetchCurrentUserProfile(); // Refresh header and form with new data
            toggleProfileInfoEdit(false); // Exit edit mode
        }
    });

    // Profile Info Form
    profileInfoForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(profileInfoForm);
        const result = await postData('./php_actions/update_user_profile.php', formData);
        showToast(result.message, result.success ? 'success' : 'error');
        if (result.success) {
            fetchCurrentUserProfile(); // Refresh header and form with new data
        }
    });

    // Image Preview on File Select
    profileImageInput.addEventListener('change', () => {
        const file = profileImageInput.files[0];
        if (file) {
            profileImagePreview.src = URL.createObjectURL(file);
        }
    });

    // Change Password Form
    changePasswordForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(changePasswordForm);
        const result = await postData('./php_actions/change_password.php', formData);
        showToast(result.message, result.success ? 'success' : 'error');
        if (result.success) {
            changePasswordForm.reset();
        }
    });

    // Password Visibility Toggle
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', e => {
            const input = e.currentTarget.parentElement.querySelector('input');
            const icon = e.currentTarget.querySelector('.password-toggle-icon');

            // Toggle the password visibility
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }

            // Re-initialize the icon
            lucide.createIcons({
                elements: [icon]
            });
        });
    });

    // --- Modal Functions ---
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) {
            console.error("Error: Modal element not found for ID:", modalId);
            return;
        }
        modal.classList.remove('hidden');
        setTimeout(() => {
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.remove('opacity-0', 'scale-95');
                modalContent.classList.add('opacity-100', 'scale-100');
            }
        }, 10);
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) {
            modalContent.classList.remove('opacity-100', 'scale-100');
            modalContent.classList.add('opacity-0', 'scale-95');
        }
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
    window.closeModal = closeModal;

    // Updated function to accept an optional filter
    function showSection(sectionId, filter = null) {
        contentSections.forEach(section => {
            section.classList.toggle('hidden', section.id !== `${sectionId}-content`);
        });

        sidebarLinks.forEach(link => {
            const isSelected = link.dataset.section === sectionId;
            link.classList.toggle('bg-indigo-700', isSelected);
            link.classList.toggle('text-white', isSelected);
            link.classList.toggle('shadow-md', isSelected);
            link.classList.toggle('text-gray-300', !isSelected);
            link.classList.toggle('hover:bg-gray-700', !isSelected);
            link.classList.toggle('hover:text-white', !isSelected);
        });

        // Special handling for my-profile as it's not in the sidebar
        if (sectionId === 'my-profile') {
            sidebarLinks.forEach(link => {
                link.classList.remove('bg-indigo-700', 'text-white', 'shadow-md');
                link.classList.add('text-gray-300', 'hover:bg-gray-700', 'hover:text-white');
            });
        }

        // Trigger data fetch/render for the active section
        if (sectionId === 'dashboard') {
            fetchDashboardStats();
            fetchAllActivityLog('dashboard-activity-log'); // Fetch for dashboard
        } else if (sectionId === 'customers') {
            fetchAllCustomers();
        } else if (sectionId === 'restaurants') {
            // If a filter is passed, apply it to the dropdown
            if (filter !== null && restaurantStatusFilter) {
                restaurantStatusFilter.value = filter;
            }
            fetchAllRestaurants(); // This will automatically apply the filter
        } else if (sectionId === 'admins') {
            fetchAllAdmins();
        } else if (sectionId === 'settings') {
            // No need to call the fetch function here, as it's called on page load
            // and we want the data to persist until a save.
        } else if (sectionId === 'my-profile') {
            fetchCurrentUserProfile();
            fetchActivityLog();
            toggleProfileInfoEdit(false);
        }

        if (window.innerWidth < 1024) {
            toggleSidebar();
        }
    }

    // Add event listeners to sidebar links
    sidebarLinks.forEach(link => {
        link.addEventListener('click', () => {
            showSection(link.dataset.section);
        });
    });

    // Add event listener for the "Total Customers" card
    totalCustomersCard.addEventListener('click', () => {
        showSection('customers');
    });

    // Add event listeners for restaurant stat cards
    totalRestaurantsCard.addEventListener('click', () => {
        showSection('restaurants', 'all'); // 'all' is the value for "All Statuses"
    });
    pendingRestaurantsCard.addEventListener('click', () => {
        showSection('restaurants', '0'); // '0' is the value for "Pending"
    });
    approvedRestaurantsCard.addEventListener('click', () => {
        showSection('restaurants', '1'); // '1' is the value for "Approved"
    });
    rejectedRestaurantsCard.addEventListener('click', () => {
        showSection('restaurants', '2'); // '2' is the value for "Rejected"
    });


    // Initialize Lucide icons
    lucide.createIcons();

    // Initial load
    showSection('dashboard');
    fetchDashboardStats();
    fetchNewRestaurantNotifications(); // Fetch initial count/notifications on load
    loadAndDisplayBrandInfo(); // Load brand info for header on page load
    fetchCurrentUserProfile();
});
