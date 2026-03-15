document.addEventListener('DOMContentLoaded', () => {
    // Notification System Elements
    const notificationButton = document.getElementById('notification-button');
    const notificationDropdownMenu = document.getElementById('notification-dropdown-menu');
    const notificationBadge = document.getElementById('notification-badge');

    // Toggle notification dropdown
    notificationButton.addEventListener('click', () => {
        const isHidden = notificationDropdownMenu.classList.contains('hidden');

        // Close profile dropdown if open
        if (profileDropdownMenu) {
            profileDropdownMenu.classList.add('hidden');
            profileDropdownMenu.classList.remove('opacity-100');
        }

        if (isHidden) {
            notificationDropdownMenu.classList.remove('hidden');
            setTimeout(() => {
                notificationDropdownMenu.classList.add('opacity-100');
                notificationDropdownMenu.classList.remove('opacity-0');
            }, 10);
        } else {
            notificationDropdownMenu.classList.remove('opacity-100');
            notificationDropdownMenu.classList.add('opacity-0');
            setTimeout(() => {
                notificationDropdownMenu.classList.add('hidden');
            }, 200);
        }
    });

    // Close notification dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!notificationButton.contains(e.target) && !notificationDropdownMenu.contains(e.target)) {
            notificationDropdownMenu.classList.remove('opacity-100');
            notificationDropdownMenu.classList.add('opacity-0');
            setTimeout(() => {
                notificationDropdownMenu.classList.add('hidden');
            }, 200);
        }
    });

    // Load initial profile data
    loadProfileData();

    // Handle password change form submission
    // Password change functionality has been moved to initializePasswordHandling()

    // Fetch restaurant details and update greeting
    fetch('php_actions/fetch_current_restaurant_details.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.restaurant) {
                const greetingElement = document.getElementById('restaurantGreeting');
                greetingElement.innerHTML = `Hi, <strong class="font-bold">${data.restaurant.restaurant_name}</strong>!`;
            } else {
                console.error('Failed to fetch restaurant details:', data);
            }
        })
        .catch(error => {
            console.error('Error fetching restaurant details:', error);
            const greetingElement = document.getElementById('restaurantGreeting');
            greetingElement.textContent = 'Welcome!';
        });

    //Elements Sections
    const sidebar = document.getElementById('sidebar');
    const openSidebarBtn = document.getElementById('open-sidebar');
    const closeSidebarBtn = document.getElementById('close-sidebar');
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    const contentSections = document.querySelectorAll('.content-section');
    const profileMenuButton = document.getElementById('profile-menu-button');
    const profileDropdownMenu = document.getElementById('profile-dropdown-menu');
    const logoutButton = document.getElementById('logout-button');

    // Add click handlers for profile menu items
    profileDropdownMenu.querySelectorAll('button[data-section]').forEach(button => {
        button.addEventListener('click', () => {
            showSection(button.dataset.section);
            // Close the dropdown
            profileDropdownMenu.classList.add('hidden', 'opacity-0');
            profileDropdownMenu.classList.remove('opacity-100');
        });
    });

    // Profile Page Handlers
    const resetFormBtn = document.getElementById('reset-form-btn');
    const visibilityToggle = document.getElementById('visibility-toggle');
    const changePasswordBtn = document.getElementById('change-password-btn');

    if (resetFormBtn) {
        resetFormBtn.addEventListener('click', () => {
            if (confirm('Are you sure you want to reset the form? All unsaved changes will be lost.')) {
                loadProfileData();
            }
        });
    }

    if (visibilityToggle) {
        visibilityToggle.addEventListener('change', async (e) => {
            try {
                const response = await fetch('./php_actions/update_restaurant_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        active_status: e.target.checked ? 1 : 0
                    })
                });

                const data = await response.json();
                if (data.success) {
                    showToast('Restaurant visibility updated successfully');
                    updateStatusBadges(data.status, data.active_status);
                } else {
                    showToast(data.error, 'error');
                    e.target.checked = !e.target.checked; // Revert the toggle
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Failed to update restaurant visibility', 'error');
                e.target.checked = !e.target.checked; // Revert the toggle
            }
        });
    }

    function updateStatusBadges(status, activeStatus) {
        const activeBadge = document.getElementById('restaurant-active-badge');

        // Update the status badge in the Quick Information card
        if (activeStatus) {
            activeBadge.className = 'flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800';
            activeBadge.innerHTML = '<span class="w-2 h-2 bg-green-600 rounded-full mr-1"></span> Active';
        } else {
            activeBadge.className = 'flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800';
            activeBadge.innerHTML = '<span class="w-2 h-2 bg-gray-500 rounded-full mr-1"></span> Inactive';
        }

        // Update visibility toggle if it exists
        if (visibilityToggle) {
            visibilityToggle.checked = activeStatus === 1;
        }
    }

    async function loadProfileData() {
        try {
            const response = await fetch('./php_actions/fetch_current_restaurant_details.php');
            const data = await response.json();

            if (data.success) {
                const restaurant = data.restaurant;

                // Update form fields - only if elements exist
                const formElements = {
                    'restaurant-name': restaurant.restaurant_name,
                    'owner-name': restaurant.owner_name,
                    'email': restaurant.email,
                    'phone': restaurant.phone,
                    'pan-no': restaurant.pan_no,
                    'location': restaurant.location
                };

                Object.entries(formElements).forEach(([id, value]) => {
                    const element = document.getElementById(id);
                    if (element) element.value = value;
                });

                // Update display fields - only if elements exist
                const displayRestaurantName = document.getElementById('display-restaurant-name');
                if (displayRestaurantName) {
                    displayRestaurantName.textContent = restaurant.restaurant_name;
                }

                const displayLocation = document.getElementById('display-location');
                if (displayLocation) {
                    const locationSpan = displayLocation.querySelector('span');
                    if (locationSpan) locationSpan.textContent = restaurant.location;
                }

                const memberSince = document.getElementById('member-since');
                if (memberSince && restaurant.restaurant_created_at) {
                    memberSince.textContent = new Date(restaurant.restaurant_created_at).toLocaleDateString();
                }

                // Update logo - only if element exists
                if (restaurant.logo) {
                    const logoElement = document.getElementById('restaurant-logo');
                    if (logoElement) logoElement.src = restaurant.logo;
                }

                // Update status badges
                updateStatusBadges(restaurant.status, restaurant.active_status);

            } else {
                showToast(data.error, 'error');
            }
        } catch (error) {
            console.error('Error loading profile data:', error);
            showToast('Error loading profile data', 'error');
        }
    }
    const headerBrandLogo = document.getElementById('headerBrandLogo');
    const headerBrandName = document.getElementById('headerBrandName');
    const menuItemsGrid = document.getElementById('menu-items-grid');

    const toggleAddItemFormBtn = document.getElementById('toggle-add-item-form-btn');
    const menuListTableContainer = document.getElementById('menu-list-table-container');
    const addMenuItemFormContainer = document.getElementById('add-menu-item-form-container');
    const addMenuItemForm = document.getElementById('add-menu-item-form');
    const addItemMessage = document.getElementById('add-item-message');
    const itemCategoryIdSelect = document.getElementById('item_category_id');
    const menuSearchInput = document.getElementById('menuSearchInput');
    const liveOrdersGrid = document.getElementById('live-orders-grid');
    const orderStatusFilters = document.getElementById('order-status-filters');
    const orderSearchInput = document.getElementById('orderSearchInput');
    const allOrdersTableBody = document.getElementById('all-orders-table-body');

    // Staff Management Elements
    const toggleAddStaffFormBtn = document.getElementById('toggle-add-staff-form-btn');
    const staffListContainer = document.getElementById('staff-list-container');
    const addStaffFormContainer = document.getElementById('add-staff-form-container');
    const addStaffForm = document.getElementById('add-staff-form');


    //Modal Sections
    const menuItemModal = document.getElementById('menu-item-details-modal');
    const menuItemModalTitle = document.getElementById('menu-item-modal-title');
    const menuItemModalLoading = document.getElementById('menu-item-modal-loading');
    const menuItemDetailsView = document.getElementById('menu-item-details-view');
    const menuItemEditForm = document.getElementById('menu-item-edit-form');
    const deleteMenuItemBtn = document.getElementById('deleteMenuItemBtn');
    const editMenuItemBtn = document.getElementById('editMenuItemBtn');
    const saveMenuItemBtn = document.getElementById('saveMenuItemBtn');
    const cancelEditMenuItemBtn = document.getElementById('cancelEditMenuItemBtn');
    const orderModalBody = document.getElementById('order-modal-body');
    const orderModalFooter = document.getElementById('order-modal-footer');
    const orderModalLoading = document.getElementById('order-modal-loading');
    const orderModal = document.getElementById('order-details-modal');
    const orderModalTitle = document.getElementById('order-modal-title');

    let allMenuItems = []; // To store all menu items for searching
    let allOrders = [];
    let currentOrderFilter = 'all'; // To track the current status filter

    let liveOrderInterval; // To hold the interval for live order fetching
    let previousOrderCount = 0; // For sound notification

    let cancelReasonModal = null;
    let cancelReasonInput = null;


    // Mock Data

    const recentOrders = [{
        id: '#001',
        customer: 'Alice Smith',
        total: 45.00,
        status: 'Completed',
        date: '2025-06-25 14:30'
    },
    {
        id: '#002',
        customer: 'Bob Johnson',
        total: 22.50,
        status: 'Pending',
        date: '2025-06-25 15:00'
    },
    ];

    const topSellingItems = [{
        name: 'Classic Burger',
        sales: 320,
        revenue: 3200
    },
    {
        name: 'Pepperoni Pizza',
        sales: 280,
        revenue: 4200
    },
    ];

    const staff = [{
        id: 1,
        name: 'Admin User',
        email: 'admin@example.com',
        role: 'Manager'
    },
    {
        id: 2,
        name: 'John Waiter',
        email: 'waiter1@example.com',
        role: 'Waiter'
    },
    ];

    const customers = [{
        id: 1,
        name: 'Alice Smith',
        email: 'alice@example.com',
        totalOrders: 15
    },
    {
        id: 2,
        name: 'Bob Johnson',
        email: 'bob@example.com',
        totalOrders: 8
    },
    ];


    // --- Reusable Toast Notification Function ---
    window.showToast = function (message, type = 'success', duration = 5000) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;

        let icon;
        switch (type) {
            case 'success':
                icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>';
                break;
            case 'error':
                icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
                break;
            case 'info':
                icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" x2="12" y1="16" y2="12"></line><line x1="12" x2="12.01" y1="8" y2="8"></line></svg>';
                break;
        }

        toast.innerHTML = `${icon}<span>${message}</span><button class="toast-close">&times;</button>`;
        container.appendChild(toast);

        const removeToast = () => {
            toast.style.animation = 'fadeOut 0.5s forwards';
            toast.addEventListener('animationend', () => toast.remove(), {
                once: true
            });
        };

        toast.querySelector('.toast-close').addEventListener('click', removeToast);
        setTimeout(removeToast, duration - 500);
    }



    // --- Core UI Functions ---
    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
    }
    openSidebarBtn.addEventListener('click', toggleSidebar);
    closeSidebarBtn.addEventListener('click', toggleSidebar);

    // --- Profile Management ---
    const myProfileButton = document.querySelector('[data-section="profile"]');
    if (myProfileButton) {
        myProfileButton.addEventListener('click', () => {
            showSection('profile');
        });
    }

    // Profile form submission is now handled in the profile management section
    const profileForm = document.getElementById('profile-form');


    async function loadAndDisplayBrandInfo() {
        try {
            const response = await fetch('./php_actions/fetch_brand_settings.php');
            const settings = await response.json();
            if (settings && !settings.error) {
                headerBrandLogo.src = settings.brand_logo || 'https://placehold.co/32x32/E2E8F0/4A5568?text=FD';
                headerBrandName.textContent = settings.brand_name || 'FoodHub';
            }
        } catch (error) {
            console.error("Error fetching brand settings:", error);
        }
    }


    // --- Section Navigation ---

    function showSection(sectionId) {
        contentSections.forEach(section => {
            // Handle special sections like profile that don't have '-content' suffix
            const sectionToMatch = section.id === 'profile-section' ? 'profile' : section.id.replace('-content', '');
            section.classList.toggle('hidden', sectionToMatch !== sectionId);
        });
        sidebarLinks.forEach(link => {
            const isSelected = link.dataset.section === sectionId;
            link.classList.toggle('bg-indigo-700', isSelected);
            link.classList.toggle('text-white', isSelected);
            link.classList.toggle('shadow-md', isSelected);
            link.classList.toggle('text-gray-300', !isSelected);
            link.classList.toggle('hover:bg-gray-700', !isSelected);
        });


        // Clear any existing interval
        if (liveOrderInterval) {
            clearInterval(liveOrderInterval);
        }


        if (sectionId === 'menu') {
            fetchAndRenderMenuItems();
            showMenuList();
        }
        if (sectionId === 'orders') fetchAllOrders();
        if (sectionId === 'staff') {
            // Use a timeout to ensure the DOM is ready and the function is available
            setTimeout(() => {
                if (typeof window.fetchAndDisplayStaff === 'function') {
                    window.fetchAndDisplayStaff();
                } else {
                    console.error('fetchAndDisplayStaff function not available');
                }
                if (typeof window.showStaffList === 'function') {
                    window.showStaffList();
                }
            }, 100);
        }
        if (sectionId === 'customers') fetchAndRenderCustomers();
        if (sectionId === 'live-orders') {
            fetchAndRenderLiveOrders(); // Initial fetch
            liveOrderInterval = setInterval(fetchAndRenderLiveOrders, 30000); // Refresh every 30 seconds
        }
        if (window.innerWidth < 1024) toggleSidebar();

    }

    sidebarLinks.forEach(link => {
        link.addEventListener('click', () => showSection(link.dataset.section));
    });

    profileMenuButton.addEventListener('click', (event) => {
        event.stopPropagation();
        profileDropdownMenu.classList.toggle('hidden');
        setTimeout(() => {
            profileDropdownMenu.classList.toggle('opacity-0');
            profileDropdownMenu.classList.toggle('opacity-100');
        }, 10);
    });

    document.addEventListener('click', (event) => {
        if (!profileDropdownMenu.contains(event.target) && !profileMenuButton.contains(event.target)) {
            profileDropdownMenu.classList.add('hidden', 'opacity-0');
            profileDropdownMenu.classList.remove('opacity-100');
        }
    });

    logoutButton.addEventListener('click', async () => {
        try {
            const response = await fetch('php_actions/logout.php', {
                method: 'POST'
            });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const result = await response.json();
            if (result.success) {
                window.location.href = 'login.php';
            } else {
                alert('Logout failed. Please try again.');
            }
        } catch (error) {
            alert('An error occurred during logout.');
        }
    });

    // --- Staff Management UI Logic ---

    function showStaffList() {
        staffListContainer.classList.remove('hidden');
        addStaffFormContainer.classList.add('hidden');
        toggleAddStaffFormBtn.textContent = 'Add New Staff';
    }

    function showAddStaffForm() {
        staffListContainer.classList.add('hidden');
        addStaffFormContainer.classList.remove('hidden');
        toggleAddStaffFormBtn.textContent = 'Show All Staffs';
        addStaffForm.reset();
    }

    toggleAddStaffFormBtn.addEventListener('click', () => {
        showAddStaffForm();
    });

    // Handle "Show All Staffs" button click
    const showAllStaffsBtn = document.getElementById('show-all-staffs-btn');
    if (showAllStaffsBtn) {
        showAllStaffsBtn.addEventListener('click', () => {
            showStaffList();
        });
    }

    addStaffForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const addStaffMessage = document.getElementById('add-staff-message');
        addStaffMessage.textContent = 'Adding staff member...';

        const formData = new FormData(addStaffForm);

        try {
            const response = await fetch('php_actions/add_staff.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            // Clear any previous messages
            addStaffMessage.textContent = '';

            if (result.success) {
                addStaffForm.reset();
                showToast(result.message, 'success');

                // Then fetch and update the staff list (this will include the new staff)
                await fetchAndDisplayStaff();
                // First show the staff list (which will be empty briefly)
                showStaffList();


            } else {
                // Only show error message if there's actually an error
                if (result.error) {
                    showToast(result.error, 'error');
                }
            }
        } catch (error) {
            addStaffMessage.textContent = '';
            //showToast('An error occurred while processing your request.', 'error');
            console.error('Error adding staff:', error);
        }
    });

    function showMenuList() {
        menuItemsGrid.classList.remove('hidden');
        addMenuItemFormContainer.classList.add('hidden');
        document.getElementById('menu-search-container').classList.remove('hidden'); // Show Search
        toggleAddItemFormBtn.textContent = 'Add New Item';
    }

    async function showAddItemForm() {
        menuItemsGrid.classList.add('hidden');
        addMenuItemFormContainer.classList.remove('hidden');
        document.getElementById('menu-search-container').classList.add('hidden'); // Hide search
        toggleAddItemFormBtn.textContent = 'Show All Items';
        addItemMessage.textContent = '';
        addMenuItemForm.reset();
        await fetchAndPopulateCategories();
    }

    toggleAddItemFormBtn.addEventListener('click', () => {
        if (addMenuItemFormContainer.classList.contains('hidden')) {
            showAddItemForm();
        } else {
            showMenuList();
        }
    });

    addMenuItemForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        //addItemMessage.className = 'text-sm font-medium text-blue-600 mt-2';
        addItemMessage.textContent = 'Adding item...';
        const formData = new FormData(addMenuItemForm);

        try {
            const response = await fetch('php_actions/add_menu_item.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.success) {
                //addItemMessage.className = 'text-sm font-medium text-green-600 mt-2';
                showToast(result.message, 'success');
                addItemMessage.textContent = result.message;
                addMenuItemForm.reset();
                showMenuList();
                fetchAndRenderMenuItems();
            } else {
                //addItemMessage.className = 'text-sm font-medium text-red-600 mt-2';

                addItemMessage.textContent = result.message || 'Failed to add item.';
                showToast(result.message, 'error');
            }
        } catch (error) {
            // addItemMessage.className = 'text-sm font-medium text-red-600 mt-2';
            // addItemMessage.textContent = 'An error occurred. Please try again.';
            showToast('An error occurred. Please try again.', 'error');
        }
    });


    async function fetchAndPopulateCategories() {
        itemCategoryIdSelect.innerHTML = '<option value="">Loading categories...</option>';
        try {
            const response = await fetch('php_actions/fetch_categories.php');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const categoriesData = await response.json();
            itemCategoryIdSelect.innerHTML = '<option value="">Select a category</option>';

            if (categoriesData.error) {
                itemCategoryIdSelect.innerHTML = '<option value="">Error loading categories</option>';
                return;
            }
            if (categoriesData.length === 0) {
                itemCategoryIdSelect.innerHTML = '<option value="">No categories found</option>';
                return;
            }
            categoriesData.forEach(category => {
                const option = document.createElement('option');
                option.value = category.category_id;
                option.textContent = category.category_name;
                itemCategoryIdSelect.appendChild(option);
            });

            // Add "Add New Category" option at the end
            const addNewOption = document.createElement('option');
            addNewOption.value = 'add_new';
            addNewOption.textContent = '+ Add New Category';
            addNewOption.style.color = '#4f46e5'; // Indigo color
            addNewOption.style.fontWeight = '500';
            itemCategoryIdSelect.appendChild(addNewOption);

        } catch (error) {
            console.error('Error fetching categories:', error);
            itemCategoryIdSelect.innerHTML = '<option value="">Failed to load categories</option>';
        }
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            setTimeout(() => modal.querySelector('.modal-content')?.classList.add('opacity-100', 'scale-100'), 10);
        }
    }

    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.querySelector('.modal-content')?.classList.remove('opacity-100', 'scale-100');
            setTimeout(() => modal.classList.add('hidden'), 200);
        }
    }

    function setupCategorySelectListener() {
        if (!itemCategoryIdSelect) return;

        itemCategoryIdSelect.addEventListener('change', async (event) => {
            if (event.target.value === 'add_new') {
                openModal('add-category-modal');
                event.target.value = ''; // Reset select
            }
        });
    }

    function setupAddCategoryForm() {
        const addCategoryForm = document.getElementById('add-category-form');
        const addCategoryModal = document.getElementById('add-category-modal');
        const cancelAddCategoryBtn = document.getElementById('cancel-add-category');

        if (!addCategoryForm || !addCategoryModal || !cancelAddCategoryBtn) return;

        // Handle form submission
        addCategoryForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const categoryName = document.getElementById('category_name').value.trim();
            const description = document.getElementById('category_description').value.trim();

            if (!categoryName) {
                showToast('Category name is required', 'error');
                return;
            }

            try {
                const response = await fetch('php_actions/add_category.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        category_name: categoryName,
                        description: description
                    })
                });

                const result = await response.json();

                if (result.success) {
                    showToast('Category added successfully', 'success');
                    addCategoryModal.classList.add('hidden');
                    addCategoryForm.reset();

                    // Refresh the category dropdown
                    await fetchAndPopulateCategories();

                    // Select the newly added category
                    if (result.category) {
                        itemCategoryIdSelect.value = result.category.category_id;
                    }
                } else {
                    showToast(result.message || 'Failed to add category', 'error');
                }
            } catch (error) {
                console.error('Error adding category:', error);
                showToast('An error occurred while adding the category', 'error');
            }
        });

        // Handle cancel button
        cancelAddCategoryBtn.addEventListener('click', function () {
            addCategoryModal.classList.add('hidden');
            addCategoryForm.reset();
        });
    }

    // --- Data Fetching & Rendering ---
    async function loadAndDisplayBrandInfo() {
        try {
            const response = await fetch('./php_actions/fetch_brand_settings.php');
            const settings = await response.json();
            if (settings && !settings.error) {
                headerBrandLogo.src = settings.brand_logo || 'https://placehold.co/32x32/E2E8F0/4A5568?text=FD';
                headerBrandName.textContent = settings.brand_name || 'FoodHub';
            }
        } catch (error) {
            console.error("Error fetching brand settings:", error);
        }
    }


    async function fetchAndRenderMenuItems() {
        menuItemsGrid.innerHTML = '<p class="text-gray-500 col-span-full">Loading menu items...</p>';
        try {
            const response = await fetch('php_actions/fetch_menu_items.php');
            const menuItemsData = await response.json();

            if (menuItemsData.error) {
                menuItemsGrid.innerHTML = `<p class="text-red-500 col-span-full">Error: ${menuItemsData.error}</p>`;
                return;
            }

            // Store all menu items for searching
            allMenuItems = menuItemsData;

            // Render the items
            renderMenuItemsGrid(menuItemsData);
        } catch (error) {
            menuItemsGrid.innerHTML = '<p class="text-red-500 col-span-full">Failed to load menu items.</p>';
            console.error('Error fetching menu items:', error);
        }
    }


    function renderMenuItemsGrid(items) {
        if (items.length === 0) {
            menuItemsGrid.innerHTML = '<p class="text-gray-500 col-span-full">No menu items found.</p>';
            return;
        }

        menuItemsGrid.innerHTML = '';
        items.forEach(item => {
            const gridItem = document.createElement('div');
            gridItem.className = 'bg-white rounded-lg shadow-md overflow-hidden cursor-pointer transition-transform duration-200 hover:scale-105';
            gridItem.dataset.id = item.id;
            gridItem.innerHTML = `
            <img src="${item.img || 'https://placehold.co/300x200/E2E8F0/4A5568?text=No+Image'}" alt="${item.name}" class="w-full h-32 object-cover">
            <div class="p-4">
                <h4 class="font-semibold text-gray-800 truncate">${item.name}</h4>
                <p class="text-sm text-gray-600 mt-1">रु${parseFloat(item.price).toFixed(2)}</p>
                <p class="text-xs text-gray-500 mt-1 ${item.is_available == 0 ? 'text-red-500' : ''}">
                    ${item.is_available == 1 ? 'Available' : 'Unavailable'}
                </p>
            </div>
        `;
            gridItem.addEventListener('click', () => openMenuItemModal(item.id, 'view'));
            menuItemsGrid.appendChild(gridItem);
        });
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove('hidden');
        setTimeout(() => {
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) modalContent.classList.add('opacity-100', 'scale-100');
        }, 10);
    }

    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) modalContent.classList.remove('opacity-100', 'scale-100');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    function applyMenuSearch() {
        const searchTerm = menuSearchInput.value.toLowerCase().trim();
        const startDate = document.getElementById('start-date')?.value;
        const endDate = document.getElementById('end-date')?.value;

        let filteredItems = [...allMenuItems];

        // Apply date filter if dates are set
        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            end.setHours(23, 59, 59); // Include the entire end date

            filteredItems = filteredItems.filter(item => {
                if (!item.created_at) return true;
                const itemDate = new Date(item.created_at);
                return itemDate >= start && itemDate <= end;
            });
        }

        // Apply search term filter
        if (searchTerm !== '') {
            filteredItems = filteredItems.filter(item =>
                item.name.toLowerCase().includes(searchTerm) ||
                (item.description && item.description.toLowerCase().includes(searchTerm)) ||
                (item.category_name && item.category_name.toLowerCase().includes(searchTerm))
            );
        }

        renderMenuItemsGrid(filteredItems);
    }

    function playNotificationSound() {
        // Ensure Tone.js is available
        if (typeof Tone !== 'undefined') {
            // Create a simple synth and play a note
            const synth = new Tone.Synth().toDestination();
            synth.triggerAttackRelease("C5", "8n");
        }
    }

    async function fetchAndRenderLiveOrders() {
        try {
            const response = await fetch('./php_actions/fetch_pending_orders.php');
            const orders = await response.json();

            if (orders.error) {
                console.error('Error fetching pending orders:', orders.error);
                return;
            }

            // Check for new orders and play sound regardless of current section
            if (orders.length > previousOrderCount) {
                playNotificationSound();
                // Show a toast notification for new orders
                showToast(`New order${orders.length - previousOrderCount > 1 ? 's' : ''} received!`, 'info');
            }
            previousOrderCount = orders.length;

            // Only update UI if the live orders grid exists and is visible
            const liveOrdersGrid = document.getElementById('live-orders-grid');
            if (liveOrdersGrid) {
                liveOrdersGrid.innerHTML = '';
                if (orders.length === 0) {
                    liveOrdersGrid.innerHTML = '<p class="text-gray-500 col-span-full">No pending orders at the moment.</p>';
                    return;
                }
                orders.forEach(order => {
                    const orderCard = document.createElement('div');
                    orderCard.className = 'bg-white rounded-xl shadow-lg p-4 flex flex-col';
                    const itemsHtml = order.items.map(item => `<li>${item.quantity} x ${item.name}</li>`).join('');

                    orderCard.innerHTML = `
                            <div class="flex-grow">
                                <div class="flex justify-between items-start">
                                    <h4 class="text-lg font-bold text-gray-800">Order #${order.id}</h4>
                                    <span class="text-sm font-medium text-gray-500">${new Date(order.order_date_time).toLocaleString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: true
                    })}</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Customer: <span class="font-semibold">${order.customer_name}</span></p>
                                <p class="text-sm text-gray-600">Total: <span class="font-bold">रु${order.total_amount}</span></p>
                                <p class="text-sm text-gray-600">Payment: <span class="font-semibold">${order.payment_method} (${order.payment_status})</span></p>
                                
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-200 flex justify-end">
                                <button class="live-order-details-btn px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700" data-order-id="${order.id}">
                                    View Details
                                </button>
                            </div>
                            
                        `;
                    liveOrdersGrid.appendChild(orderCard);
                });
            }
        } catch (error) {
            const liveOrdersGrid = document.getElementById('live-orders-grid');
            if (liveOrdersGrid) {
                liveOrdersGrid.innerHTML = '<p class="text-red-500 col-span-full">Failed to load live orders.</p>';
            }
        }

    } // Close fetchAndRenderLiveOrders function

    // Add event listener for menu search
    if (menuSearchInput) {
        menuSearchInput.addEventListener('input', applyMenuSearch);
    }

    async function openMenuItemModal(itemId, mode) {
        openModal('menu-item-details-modal');
        menuItemModalLoading.classList.remove('hidden');
        menuItemDetailsView.classList.add('hidden');
        menuItemEditForm.classList.add('hidden');

        [deleteMenuItemBtn, editMenuItemBtn, saveMenuItemBtn, cancelEditMenuItemBtn].forEach(btn => btn.classList.add('hidden'));

        try {
            const response = await fetch(`php_actions/fetch_menu_item_details.php?id=${itemId}`);
            const item = await response.json();
            if (item.error) throw new Error(item.error);

            menuItemModalLoading.classList.add('hidden');

            if (mode === 'view') {
                menuItemModalTitle.textContent = 'Menu Item Details';
                menuItemDetailsView.innerHTML = `
                        <img src="${item.img || 'https://placehold.co/400x250/E2E8F0/4A5568?text=No+Image'}" alt="${item.name}" class="w-full h-48 object-cover rounded-lg mb-4">
                        <p><strong>Name:</strong> ${item.name}</p>
                        <p><strong>Category:</strong> ${item.category_name}</p>
                        <p><strong>Price:</strong> रु${parseFloat(item.price).toFixed(2)}</p>
                        <p><strong>Description:</strong> ${item.description || 'N/A'}</p>
                        <p><strong>Status:</strong> <span class="${item.is_available == 1 ? 'text-green-600' : 'text-red-600'}">${item.is_available == 1 ? 'Available' : 'Unavailable'}</span></p>
                    `;
                menuItemDetailsView.classList.remove('hidden');
                editMenuItemBtn.classList.remove('hidden');
                deleteMenuItemBtn.classList.remove('hidden');
                editMenuItemBtn.onclick = () => openMenuItemModal(itemId, 'edit');
                deleteMenuItemBtn.onclick = () => deleteMenuItem(itemId);
            } else if (mode === 'edit') {
                // Edit mode logic to be added
                menuItemModalTitle.textContent = 'Edit Menu Item';
                const categories = await fetchCategories();
                const categoryOptions = categories.map(cat => `<option value="${cat.category_id}" ${cat.category_id == item.category_id ? 'selected' : ''}>${cat.category_name}</option>`).join('');

                menuItemEditForm.innerHTML = `
                        <input type="hidden" name="id" value="${item.id}">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Item Image</label>
                            <div class="mt-2 flex items-center space-x-4">
                                <img id="editImagePreview" src="${item.img || 'https://placehold.co/100x100'}" alt="Current Image" class="w-24 h-24 rounded-md object-cover bg-gray-200">
                                <label class="cursor-pointer bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    <span>Change</span>
                                    <input id="editImageInput" name="img" type="file" class="sr-only">
                                </label>
                            </div>
                        </div>
                        <div><label for="edit_name" class="block text-sm font-medium">Name</label><input type="text" name="name" id="edit_name" value="${item.name}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2"></div>
                        <div><label for="edit_category_id" class="block text-sm font-medium">Category</label><select name="category_id" id="edit_category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2">${categoryOptions}</select></div>
                        <div><label for="edit_price" class="block text-sm font-medium">Price</label><input type="number" name="price" id="edit_price" value="${item.price}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2"></div>
                        <div><label for="edit_description" class="block text-sm font-medium">Description</label><textarea name="description" id="edit_description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2">${item.description || ''}</textarea></div>
                        <div class="flex items-center"><input type="checkbox" name="is_available" id="edit_is_available" ${item.is_available == 1 ? 'checked' : ''} class="h-4 w-4 rounded border-gray-300"><label for="edit_is_available" class="ml-2 block text-sm">Available</label></div>
                    `;
                menuItemEditForm.classList.remove('hidden');
                saveMenuItemBtn.classList.remove('hidden');
                cancelEditMenuItemBtn.classList.remove('hidden');

                document.getElementById('editImageInput').addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file) document.getElementById('editImagePreview').src = URL.createObjectURL(file);
                });

                saveMenuItemBtn.onclick = () => saveMenuItemChanges();
                cancelEditMenuItemBtn.onclick = () => openMenuItemModal(itemId, 'view');
            }
        } catch (error) {
            menuItemModalLoading.innerHTML = `<p class="text-red-500">${error.message}</p>`;
        }
    }

    async function fetchCategories() {
        try {
            const response = await fetch('php_actions/fetch_categories.php');
            const categories = await response.json();
            return categories.error ? [] : categories;
        } catch (e) {
            return [];
        }
    }

    async function saveMenuItemChanges() {
        const formData = new FormData(menuItemEditForm);
        try {
            const response = await fetch('php_actions/update_menu_item.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.success) {
                showToast(result.message, 'success');
                closeModal('menu-item-details-modal');
                fetchAndRenderMenuItems();
            } else {
                //alert('Error: ' + result.message);
                showToast(result.message, 'error');
            }
        } catch (error) {
            //alert('An error occurred while saving changes.');
            showToast('An error occurred while saving changes.', 'error');

        }
    }


    async function deleteMenuItem(itemId) {
        if (!confirm('Are you sure you want to delete this menu item?')) return;

        try {
            const response = await fetch('php_actions/delete_menu_item.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: itemId
                })
            });
            const result = await response.json();
            if (result.success) {
                showToast(result.message, 'success');
                closeModal('menu-item-details-modal');
                fetchAndRenderMenuItems(); // Refresh the grid
            } else {
                //alert('Error: ' + result.message);
                showToast(result.message, 'error');
            }
        } catch (error) {
            //alert('An error occurred while deleting the item.');
            showToast('An error occurred while deleting the item.', 'error');

        }
    }

    async function fetchAndRenderRecentOrders() {
        const tableBody = document.getElementById('recent-orders-table-body');
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-gray-500">Loading recent orders...</td></tr>';

        try {
            const response = await fetch('php_actions/fetch_recent_orders.php');
            const orders = await response.json();

            if (orders.error) {
                tableBody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-red-500">Error: ${orders.error}</td></tr>`;
                return;
            }

            if (orders.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-gray-500">No orders found</td></tr>';
                return;
            }

            tableBody.innerHTML = orders.map(order => `
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-5 py-5 text-sm font-semibold">#${order.id}</td>
                            <td class="px-5 py-5 text-sm">${order.customer}</td>
                            <td class="px-5 py-5 text-sm">रु${order.total.toFixed(2)}</td>
                            <td class="px-5 py-5 text-sm">
                                <span class="relative inline-block px-3 py-1 text-xs font-semibold leading-tight rounded-full ${getStatusClass(order.status)}">
                                    ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                                </span>
                            </td>
                            <td class="px-5 py-5 text-sm">${new Date(order.date).toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            })}</td>
                        </tr>
                    `).join('');

        } catch (error) {
            console.error('Error fetching recent orders:', error);
            tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-red-500">Failed to load recent orders</td></tr>';
        }
    }

    async function fetchAndRenderTopSellingItems() {
        const tableBody = document.getElementById('top-selling-items-table-body');
        tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4">Loading top selling items...</td></tr>';

        try {
            const response = await fetch('php_actions/fetch_top_selling_items.php');
            const data = await response.json();

            if (!data.success) {
                throw new Error(data.error || 'Failed to fetch top selling items');
            }

            if (!data.items || data.items.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4">No items found</td></tr>';
                return;
            }

            tableBody.innerHTML = data.items.map((item, index) => `
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-5 py-5 text-sm text-center font-medium">${index + 1}</td>
                            <td class="px-5 py-5 text-sm text-left">${item.name}</td>
                            <td class="px-5 py-5 text-sm text-center font-medium">${item.total_quantity || 0}</td>
                            <td class="px-5 py-5 text-sm text-right">रु${parseFloat(item.total_revenue || 0).toLocaleString('en-IN')}</td>
                        </tr>
                    `).join('');
        } catch (error) {
            console.error('Error fetching top selling items:', error);
            tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-red-500">Failed to load top selling items</td></tr>';
        }
    }

    function renderAllOrders() {
        const tableBody = document.getElementById('all-orders-table-body');
        tableBody.innerHTML = recentOrders.map(order => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm">${order.id}</td>
                    <td class="px-5 py-5 text-sm">${order.customer}</td>
                    <td class="px-5 py-5 text-sm">रु${order.total.toFixed(2)}</td>
                    <td class="px-5 py-5 text-sm">
                                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight rounded-full ${order.status === 'Completed' ? 'bg-green-200 text-green-900' : 'bg-yellow-200 text-yellow-900'}">${order.status}</span>

                    </td>
                    <td class="px-5 py-5 text-sm">${order.date}</td>
                                    <td class="px-5 py-5 text-sm"><button class="text-indigo-600 hover:text-indigo-900 font-medium">View Details</button></td>

                </tr>`).join('');
    }

    async function renderStaff() {
        await fetchAndDisplayStaff();
    }

    let customerData = []; // Store customer data globally for search

    async function fetchAndRenderCustomers() {
        const tableBody = document.getElementById('customers-table-body');
        tableBody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-gray-500">Loading customers...</td></tr>';

        try {
            const response = await fetch('php_actions/fetch_customers.php');
            const data = await response.json();

            if (data.error) {
                tableBody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-red-500">Error: ${data.error}</td></tr>`;
                return;
            }

            if (!data.customers || data.customers.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-gray-500">No customers found</td></tr>';
                return;
            }

            customerData = data.customers; // Store the data globally
            renderCustomerTable(customerData); // Initial render

        } catch (error) {
            console.error('Error fetching customers:', error);
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-red-500">Failed to load customers</td></tr>';
        }
    }

    function renderCustomerTable(customers) {
        const tableBody = document.getElementById('customers-table-body');
        tableBody.innerHTML = customers.map(customer => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm font-bold">#${customer.customer_id}</td>
                    <td class="px-5 py-5 text-sm font-semibold">${customer.full_name}</td>
                    <td class="px-5 py-5 text-sm">${customer.email || 'N/A'}</td>
                    <td class="px-5 py-5 text-sm">${customer.phone || 'N/A'}</td>
                    <td class="px-5 py-5 text-sm text-center">${customer.total_orders}</td>
                    <td class="px-5 py-5 text-sm text-center">रु${customer.total_spent}</td>
                    <td class="px-5 py-5 text-sm text-center">
                        <button class="view-customer-details-btn text-indigo-600 hover:text-indigo-900 font-medium" 
                                data-customer-id="${customer.customer_id}">
                            View Details
                        </button>
                    </td>
                </tr>
            `).join('');
    }

    function applyCustomerSearch() {
        const searchTerm = document.getElementById('customerSearchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#customers-table-body tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    function getStatusClass(status) {
        switch (status.toLowerCase()) {
            case 'completed':
                return 'bg-green-100 text-green-800';
            case 'pending':
                return 'bg-yellow-100 text-yellow-800';
            case 'preparing':
                return 'bg-blue-100 text-blue-800';
            case 'delivering':
                return 'bg-purple-100 text-purple-800';
            case 'cancelled':
                return 'bg-red-100 text-red-800';
            default:
                return 'bg-gray-100 text-gray-800';
        }
    }

    async function openCustomerDetailsModal(customerId) {
        openModal('customer-details-modal');
        const modalBody = document.getElementById('customer-modal-body');
        const modalLoading = document.getElementById('customer-modal-loading');
        const modalTitle = document.getElementById('customer-modal-title');

        modalBody.classList.add('hidden');
        modalLoading.classList.remove('hidden');

        try {
            const response = await fetch(`php_actions/fetch_cus_details.php?customer_id=${customerId}`);
            const data = await response.json();

            if (data.error) throw new Error(data.error);

            modalLoading.classList.add('hidden');
            modalBody.classList.remove('hidden');

            const customer = data.customer;
            modalTitle.textContent = `Customer Details - ${customer.full_name}`;

            // Create the orders table HTML
            const ordersHtml = data.orders.map(order => `
                    <tr class="border-b">
                        <td class="py-2">#${order.order_id}</td>
                        <td class="py-2">${order.order_date_time}</td>
                        <td class="py-2">रु${order.total_amount}</td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                ${order.status.toLowerCase() === 'completed' ? 'bg-green-100 text-green-800' :
                    order.status.toLowerCase() === 'cancelled' ? 'bg-red-100 text-red-800' :
                        'bg-yellow-100 text-yellow-800'}">
                                ${order.status}
                            </span>
                        </td>
                        <td class="py-2">${order.order_items}</td>
                    </tr>
                `).join('');

            modalBody.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                            <h4 class="font-semibold text-gray-800 mb-4">Personal Information</h4>
                            <div class="space-y-2">
                                <p><span class="font-medium text-gray-700">Name:</span> ${customer.full_name}</p>
                                <p><span class="font-medium text-gray-700">Email:</span> ${customer.email || 'N/A'}</p>
                                <p><span class="font-medium text-gray-700">Phone:</span> ${customer.phone || 'N/A'}</p>
                                <p><span class="font-medium text-gray-700">Address:</span> ${customer.address || 'N/A'}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                            <h4 class="font-semibold text-gray-800 mb-4">Order Statistics</h4>
                            <div class="space-y-2">
                                <p><span class="font-medium text-gray-700">Orders with Us:</span> ${customer.total_orders}</p>
                                <p><span class="font-medium text-gray-700">Total Spent:</span> रु${customer.total_spent}</p>
                                <p><span class="font-medium text-gray-700">Last Order:</span> ${customer.last_order_date}</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-800 mb-4">Order History</h4>
                        <div class="grid grid-cols-1 gap-4">
                            ${data.orders.map(order => `
                                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                                    <div class="p-4">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-lg font-bold text-gray-900">#${order.order_id}</span>
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full ${getStatusClass(order.status)}">
                                                    ${order.status}
                                                </span>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                ${order.order_date_time}
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <div class="text-sm font-medium text-gray-500 mb-1">Order Items:</div>
                                                <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                                                    ${order.order_items.split('; ').map(item => `
                                                        <li>${item}</li>
                                                    `).join('')}
                                                </ul>
                                            </div>
                                            
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm font-medium text-gray-500">Total Amount:</span>
                                                    <span class="text-lg font-bold text-gray-900">रु${order.total_amount}</span>
                                                </div>
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="font-medium text-gray-500">Payment Method:</span>
                                                    <span class="font-medium text-gray-700">${order.payment_method}</span>
                                                </div>
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="font-medium text-gray-500">Payment Status:</span>
                                                    <span class="font-medium ${order.payment_status.toLowerCase() === 'paid' ? 'text-green-600' : 'text-yellow-600'}">
                                                        ${order.payment_status}
                                                    </span>
                                                </div>
                                                ${order.delivery_address ? `
                                                    <div class="text-sm">
                                                        <span class="font-medium text-gray-500">Delivery Address:</span>
                                                        <p class="text-gray-700 mt-1">${order.delivery_address}</p>
                                                    </div>
                                                ` : ''}
                                            </div>
                                        </div>
                                        
                                        ${order.cancel_remark ? `
                                            <div class="mt-2 p-2 bg-red-50 rounded-md">
                                                <span class="text-sm font-medium text-red-800">Cancellation Reason:</span>
                                                <p class="text-sm text-red-600">${order.cancel_remark}</p>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;

        } catch (error) {
            modalLoading.innerHTML = `<p class="text-red-500">Failed to load customer details: ${error.message}</p>`;
        }
    }

    function applyCustomerSearch() {
        const searchTerm = document.getElementById('customerSearchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#customers-table-body tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    async function fetchAllOrders() {
        allOrdersTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-gray-500">Loading orders...</td></tr>';
        try {
            const response = await fetch('php_actions/fetch_all_orders.php');
            const data = await response.json();

            if (data.error) {
                allOrdersTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-red-500">Error: ${data.error}</td></tr>`;
                return;
            }
            allOrders = data;
            applyOrderFiltersAndSearch();
        } catch (error) {
            console.error('Failed to fetch orders:', error);
            allOrdersTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-red-500">Failed to load orders.</td></tr>';
        }
    }

    function renderAllOrdersTable(ordersToRender) {
        if (!ordersToRender || ordersToRender.length === 0) {
            allOrdersTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-gray-500">No orders.....</td></tr>';
            return;
        }

        const getStatusBadge = (status) => {
            switch (status.toLowerCase()) {
                case 'pending':
                    return 'bg-yellow-200 text-yellow-900';
                case 'preparing':
                    return 'bg-blue-200 text-blue-900';
                case 'completed':
                    return 'bg-green-200 text-green-900';
                case 'cancelled':
                    return 'bg-red-200 text-red-900';
                case 'delivering':
                    return 'bg-purple-200 text-purple-900';
                default:
                    return 'bg-gray-200 text-gray-900';
            }
        };

        allOrdersTableBody.innerHTML = ordersToRender.map(order => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm font-semibold">#${order.id}</td>
                    <td class="px-5 py-5 text-sm">${order.customer_name}</td>
                    <td class="px-5 py-5 text-sm">रु${parseFloat(order.total_amount).toFixed(2)}</td>
                    <td class="px-5 py-5 text-sm">
                        <span class="relative inline-block px-3 py-1 font-semibold leading-tight rounded-full ${getStatusBadge(order.status)}">
                            ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                        </span>
                    </td>
                    <td class="px-5 py-5 text-sm">${new Date(order.order_date_time).toLocaleString('en-US', {
            year: 'numeric',
            month: 'numeric',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        })}</td>
                    <td class="px-5 py-5 text-sm">
                        <button class="text-indigo-600 hover:text-indigo-900 font-medium view-order-details-btn" data-order-id="${order.id}">
                            View Details
                        </button>
                    </td>
                </tr>
            `).join('');
    }

    function applyOrderFiltersAndSearch() {
        const searchTerm = orderSearchInput.value.toLowerCase().trim();
        let filteredOrders = allOrders;

        if (currentOrderFilter !== 'all') {
            filteredOrders = allOrders.filter(order => order.status.toLowerCase() === currentOrderFilter);
        }

        if (searchTerm) {
            filteredOrders = filteredOrders.filter(order =>
                order.id.toString().includes(searchTerm) ||
                order.customer_name.toLowerCase().includes(searchTerm)
            );
        }
        renderAllOrdersTable(filteredOrders);
    }

    async function openOrderDetailsModal(orderId) {
        openModal('order-details-modal');
        orderModalBody.classList.add('hidden');
        orderModalFooter.innerHTML = '';
        orderModalLoading.classList.remove('hidden');

        try {
            const response = await fetch(`php_actions/fetch_order_details.php?id=${orderId}`);
            const orderDetails = await response.json();

            if (orderDetails.error) throw new Error(orderDetails.error);

            orderModalLoading.classList.add('hidden');
            orderModalTitle.textContent = `Order Details #${orderDetails.id}`;

            const itemsHtml = orderDetails.items.map(item => `
                    <tr class="border-b">
                        <td class="py-2">${item.item_name}</td>
                        <td class="py-2 text-center">${item.quantity}</td>
                        <td class="py-2 text-right">रु${parseFloat(item.price).toFixed(2)}</td>
                        <td class="py-2 text-right font-medium">रु${(item.quantity * item.price).toFixed(2)}</td>
                    </tr>`).join('');

            orderModalBody.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Customer Details</h4>
                            <p><strong>Name:</strong> ${orderDetails.customer_name}</p>
                            <p><strong>Phone:</strong> ${orderDetails.customer_phone || 'N/A'}</p>
                            <p><strong>Address:</strong> ${orderDetails.delivery_address}</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Order & Payment</h4>
                            <p><strong>Date:</strong> ${new Date(orderDetails.order_date_time).toLocaleString('en-US', {
                year: 'numeric',
                month: 'numeric',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            })}</p>
                            <p><strong>Payment Method:</strong> ${orderDetails.payment_method}</p>
                            <p><strong>Payment Status:</strong> ${orderDetails.payment_status}</p>
                            <p class="font-bold text-lg mt-2"><strong>Total:</strong> रु${parseFloat(orderDetails.total_amount).toFixed(2)}</p>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-800 mb-2">Order Items</h4>
                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr class="text-left">
                                        <th class="py-2 px-2 font-semibold">Item</th>
                                        <th class="py-2 px-2 text-center font-semibold">Qty</th>
                                        <th class="py-2 px-2 text-right font-semibold">Price</th>
                                        <th class="py-2 px-2 text-right font-semibold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>${itemsHtml}</tbody>
                            </table>
                        </div>
                    </div>
                `;
            orderModalBody.classList.remove('hidden');

            let footerHtml = '';
            const currentStatus = orderDetails.status.toLowerCase();
            if (currentStatus === 'pending') {
                footerHtml += `<button class="cancel-order-btn px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700" data-order-id="${orderId}">Cancel Order</button>`;
                footerHtml += `<button class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700" onclick="updateOrderStatus(${orderId}, 'preparing')">Accept (Set to Preparing)</button>`;
            } else if (currentStatus === 'preparing') {
                footerHtml += `<button class="cancel-order-btn px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700" data-order-id="${orderId}">Cancel Order</button>`;
                footerHtml += `<button class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700" onclick="updateOrderStatus(${orderId}, 'delivering')">Ready for Delivery</button>`;
            } else if (currentStatus === 'delivering') {
                footerHtml += `<button class="cancel-order-btn px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700" data-order-id="${orderId}">Cancel Order</button>`;
            } else if (currentStatus === 'cancelled' && orderDetails.cancel_remark) {
                footerHtml += `<div class="text-sm text-gray-800">
                    <p class="font-semibold mb-1">Cancellation Reason:</p>
                    <p class="bg-red-200 text-red-900 p-3 rounded-lg border border-red-400 font-semibold shadow-sm">${orderDetails.cancel_remark}</p>
                </div>`;
            } else {
                footerHtml += `<p class="text-sm text-gray-600 italic">No actions available for this order status.</p>`;
            }
            orderModalFooter.innerHTML = footerHtml;

            // Add click event listener for notifications
            document.querySelectorAll('.notification-item').forEach(notification => {
                notification.addEventListener('click', () => {
                    const orderId = notification.dataset.orderId;
                    if (orderId) {
                        openOrderDetailsModal(orderId);
                    }
                });
            });

        } catch (error) {
            orderModalLoading.innerHTML = `<p class="text-red-500">Failed to load order details: ${error.message}</p>`;
        }
    }

    function openCancelReasonModal(orderId) {
        // Close the order details modal first
        closeModal('order-details-modal');

        if (!cancelReasonModal) {
            cancelReasonModal = document.createElement('div');
            cancelReasonModal.className = 'fixed inset-0 z-50 flex items-center justify-center';
            cancelReasonModal.innerHTML = `
                    <div class="fixed inset-0 bg-black bg-opacity-50"></div>
                    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 relative z-50">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Provide a Reason for Cancellation</h3>
                            <textarea id="cancel-reason-input" 
                                class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none focus:border-blue-500" 
                                rows="4" 
                                placeholder="Enter reason for cancellation..."></textarea>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button id="cancel-reason-close-btn" 
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                    Close
                                </button>
                                <button id="cancel-reason-done-btn" 
                                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            document.body.appendChild(cancelReasonModal);

            cancelReasonInput = document.getElementById('cancel-reason-input');

            document.getElementById('cancel-reason-close-btn').addEventListener('click', () => {
                cancelReasonModal.classList.add('hidden');
            });

            document.getElementById('cancel-reason-done-btn').addEventListener('click', () => {
                const reason = cancelReasonInput.value.trim();
                if (!reason) {
                    showToast('Please provide a reason for cancellation.', 'error');
                    return;
                }
                updateOrderStatus(orderId, 'cancelled', reason);
                cancelReasonModal.classList.add('hidden');
            });
        }

        cancelReasonInput.value = '';
        cancelReasonModal.classList.remove('hidden');
    }

    window.updateOrderStatus = async (orderId, newStatus, cancelRemark = null) => {
        const confirmationText = newStatus === 'cancelled' ? `Are you sure you want to cancel this order?` : `Are you sure you want to change this order's status to "${newStatus}"?`;
        if (!confirm(confirmationText)) return;

        try {
            const response = await fetch('php_actions/update_order_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    order_id: orderId,
                    new_status: newStatus,
                    cancel_remark: cancelRemark
                })
            });
            const result = await response.json();
            if (result.success) {
                showToast(result.message, 'success');
                closeModal('order-details-modal');
                fetchAllOrders(); // Refresh the order list
                fetchAndRenderLiveOrders();
            } else {
                showToast(result.message || 'Failed to update status.', 'error');
            }
        } catch (error) {
            showToast('An error occurred. Please try again.', 'error');
        }
    };

    // Ensure the cancel button in the modal footer triggers the openCancelReasonModal function
    orderModalFooter.addEventListener('click', (e) => {
        const target = e.target.closest('.cancel-order-btn');
        if (target) {
            const orderId = target.dataset.orderId;
            openCancelReasonModal(orderId);
        }
    });

    // --- Event Listeners for Order Management ---
    orderStatusFilters.addEventListener('click', (e) => {
        const target = e.target.closest('.order-filter-btn');
        if (!target) return;
        orderStatusFilters.querySelectorAll('.order-filter-btn').forEach(btn => {
            btn.classList.remove('bg-indigo-600', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700');
        });
        target.classList.add('bg-indigo-600', 'text-white');
        target.classList.remove('bg-gray-200', 'text-gray-700');
        currentOrderFilter = target.dataset.status;
        applyOrderFiltersAndSearch();
    });

    orderSearchInput.addEventListener('input', applyOrderFiltersAndSearch);

    allOrdersTableBody.addEventListener('click', (e) => {
        const target = e.target.closest('.view-order-details-btn');
        if (target) openOrderDetailsModal(target.dataset.orderId);
    });
    liveOrdersGrid.addEventListener('click', (e) => {
        const target = e.target.closest('.live-order-details-btn');
        if (target) {
            const orderId = target.dataset.orderId;
            openOrderDetailsModal(orderId);
        }
    });

    // Customer Management Event Listeners
    // Add debounced search for customers
    const customerSearchInput = document.getElementById('customerSearchInput');
    if (customerSearchInput) {
        let searchTimeout;
        customerSearchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(applyCustomerSearch, 300);
        });
    }

    document.getElementById('customers-table-body')?.addEventListener('click', (e) => {
        const viewBtn = e.target.closest('.view-customer-details-btn');
        if (viewBtn) {
            const customerId = viewBtn.dataset.customerId;
            openCustomerDetailsModal(customerId);
        }
    });

    // --- Initial Load ---
    // Function to load and display statistics
    async function loadAndDisplayStatistics() {
        try {
            const response = await fetch('php_actions/fetch_restaurant_stats.php');
            const data = await response.json();

            if (!data.error) {
                // Update Quick Information stats
                document.getElementById('quick-total-orders').textContent = data.total_orders || '0';
                document.getElementById('quick-total-menus').textContent = data.total_menus || '0';

                // Update total orders
                document.querySelector('#total-orders-stat').textContent = data.total_orders || '0';

                // Update total staff count
                const totalStaffElement = document.querySelector('#total-staff-count');
                if (totalStaffElement) {
                    totalStaffElement.textContent = data.total_staff || '0';
                }

                // Update total revenue (without decimal places)
                const revenueElement = document.querySelector('#total-revenue-card .text-3xl');
                if (revenueElement) {
                    revenueElement.textContent = `रु ${Math.floor(parseFloat(data.total_revenue || 0)).toLocaleString('en-IN')}`;
                }

                // Update total customers
                const customersElement = document.querySelector('#total-customers-card .text-3xl');
                if (customersElement) {
                    customersElement.textContent = data.total_customers || '0';
                }

                // Update completed orders
                const completedElement = document.querySelector('#completed-orders-card .text-3xl');
                if (completedElement) {
                    completedElement.textContent = data.completed_orders || '0';
                }

                // Update pending orders
                const pendingElement = document.querySelector('#pending-orders-card .text-3xl');
                if (pendingElement) {
                    pendingElement.textContent = data.pending_orders || '0';
                }

                // Update cancelled orders
                const cancelledElement = document.querySelector('#cancelled-orders-card .text-3xl');
                if (cancelledElement) {
                    cancelledElement.textContent = data.cancelled_orders || '0';
                }

                // Update total menu items
                const menuItemsElement = document.querySelector('#menu-items-card .text-3xl');
                if (menuItemsElement) {
                    menuItemsElement.textContent = data.total_menus || '0';
                }

                console.log('Statistics updated:', data); // For debugging
            } else {
                console.error('Error loading statistics:', data.message);
            }
        } catch (error) {
            console.error('Failed to load statistics:', error);
        }
    }

    // Function to check for new orders and create notifications
    async function checkNewOrdersForNotifications() {
        try {
            const response = await fetch('php_actions/check_new_orders.php');
            const data = await response.json();
            if (data.success) {
                // Refresh notifications if there are any new ones
                await fetchNotifications();
            }
        } catch (error) {
            console.error('Error checking new orders:', error);
        }
    }

    function initialize() {
        loadAndDisplayBrandInfo();
        loadAndDisplayStatistics(); // Load initial statistics
        fetchAndRenderRecentOrders(); // Using the new fetch function
        fetchAndRenderTopSellingItems(); // Load top selling items
        fetchAndRenderMenuItems(); // Load menu items on page load
        showSection('dashboard');
        setupCategorySelectListener();
        setupAddCategoryForm();
        lucide.createIcons();

        // Initialize notification checks
        checkNewOrdersForNotifications(); // Initial check
        setInterval(checkNewOrdersForNotifications, 30000); // Check every 30 seconds

        // Initialize live orders with auto-refresh and sound notifications
        fetchAndRenderLiveOrders(); // Initial fetch
        setInterval(fetchAndRenderLiveOrders, 30000); // Refresh live orders every 30 seconds

        // Add click handlers for statistics cards
        document.querySelector('#total-orders-stat').parentElement.addEventListener('click', () => {
            showSection('orders');
            currentOrderFilter = 'all';
            document.querySelectorAll('.order-filter-btn').forEach(btn => {
                if (btn.dataset.status === 'all') {
                    btn.classList.add('bg-indigo-600', 'text-white');
                    btn.classList.remove('bg-gray-200', 'text-gray-700');
                } else {
                    btn.classList.remove('bg-indigo-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                }
            });
            fetchAllOrders();
        });

        document.querySelector('#pending-orders-card').addEventListener('click', () => {
            showSection('orders');
            currentOrderFilter = 'pending';
            document.querySelectorAll('.order-filter-btn').forEach(btn => {
                if (btn.dataset.status === 'pending') {
                    btn.classList.add('bg-indigo-600', 'text-white');
                    btn.classList.remove('bg-gray-200', 'text-gray-700');
                } else {
                    btn.classList.remove('bg-indigo-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                }
            });
            fetchAllOrders();
        });

        document.querySelector('#completed-orders-card').addEventListener('click', () => {
            showSection('orders');
            currentOrderFilter = 'completed';
            document.querySelectorAll('.order-filter-btn').forEach(btn => {
                if (btn.dataset.status === 'completed') {
                    btn.classList.add('bg-indigo-600', 'text-white');
                    btn.classList.remove('bg-gray-200', 'text-gray-700');
                } else {
                    btn.classList.remove('bg-indigo-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                }
            });
            fetchAllOrders();
        });

        document.querySelector('#cancelled-orders-card').addEventListener('click', () => {
            showSection('orders');
            currentOrderFilter = 'cancelled';
            document.querySelectorAll('.order-filter-btn').forEach(btn => {
                if (btn.dataset.status === 'cancelled') {
                    btn.classList.add('bg-indigo-600', 'text-white');
                    btn.classList.remove('bg-gray-200', 'text-gray-700');
                } else {
                    btn.classList.remove('bg-indigo-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                }
            });
            fetchAllOrders();
        });

        // Total revenue card click handler
        document.querySelector('#total-revenue-card')?.addEventListener('click', () => {
            showSection('reports');
            // Add any reports loading function if needed
        });

        document.querySelector('#menu-items-card').addEventListener('click', () => {
            showSection('menu');
            fetchAndRenderMenuItems();
        });

        document.querySelector('#total-customers-card').addEventListener('click', () => {
            showSection('customers');
            fetchAndRenderCustomers();
        });

        document.querySelector('#staff-card')?.addEventListener('click', () => {
            showSection('staff');
            // Add any staff loading function if needed
        });

        // Set up auto-refresh for statistics, orders, and live orders (every 30 seconds)
        setInterval(() => {
            loadAndDisplayStatistics();
            fetchAndRenderRecentOrders();
            fetchAndRenderLiveOrders(); // Keep checking for new orders in any section
        }, 30000);

        // Add event listener for search input
        menuSearchInput.addEventListener('input', applyMenuSearch);

        // Add event listener for view all orders button
        document.getElementById('view-all-orders-btn').addEventListener('click', () => {
            showSection('orders');
            // Fetch fresh data when switching to orders section
            fetchAllOrders();
        });
    }

    // Initialize all the functionality
    initialize();
});

// Move this outside any nested functions and call it
function initializePasswordHandling() {
    // Initialize Change Password functionality
    const changePasswordBtn = document.getElementById('change-password-btn');
    const changePasswordModal = document.getElementById('change-password-modal');
    const cancelPasswordChangeBtn = document.getElementById('cancel-password-change');
    const changePasswordForm = document.getElementById('change-password-form');

    // Only proceed if elements exist
    if (!changePasswordBtn || !changePasswordModal || !cancelPasswordChangeBtn || !changePasswordForm) return;

    // Initialize password toggle functionality
    const togglePasswordButtons = changePasswordForm.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const input = button.parentElement.querySelector('input');
            const icon = button.querySelector('.password-toggle-icon');

            // Toggle password visibility
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            // Re-initialize lucide icons to update the icon
            lucide.createIcons();
        });
    });

    // Show change password modal
    changePasswordBtn.addEventListener('click', () => {
        changePasswordModal.classList.remove('hidden');
        changePasswordForm.reset();
        // Reset all password fields to type password and icons to eye
        togglePasswordButtons.forEach(button => {
            const input = button.parentElement.querySelector('input');
            const icon = button.querySelector('.password-toggle-icon');
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        });
        lucide.createIcons();
    });

    // Hide change password modal
    cancelPasswordChangeBtn.addEventListener('click', () => {
        changePasswordModal.classList.add('hidden');
        changePasswordForm.reset();
    });

    // Handle password change submission
    changePasswordForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        e.stopPropagation();

        const currentPassword = document.getElementById('current-password').value;
        const newPassword = document.getElementById('new-password').value;
        const confirmPassword = document.getElementById('confirm-password').value;

        if (!currentPassword || !newPassword || !confirmPassword) {
            showToast('Please fill in all fields', 'error');
            return;
        }

        if (newPassword !== confirmPassword) {
            showToast('New passwords do not match', 'error');
            return;
        }

        if (newPassword.length < 6) {
            showToast('New password must be at least 6 characters long', 'error');
            return;
        }

        try {
            const response = await fetch('php_actions/change_restaurant_password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword
                }),
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (data.success) {
                showToast('Password changed successfully', 'success');
                changePasswordModal.classList.add('hidden');
                changePasswordForm.reset();
            } else {
                showToast(data.message || 'Failed to change password', 'error');
            }
        } catch (error) {
            console.error('Error changing password:', error);
            showToast('An error occurred while changing the password', 'error');
        }
    });
}
// Initialize password handling functionality
document.addEventListener('DOMContentLoaded', function () {
    // Initialize Profile Event Listeners
    initializeProfileEventListeners();

    initializePasswordHandling();

});

// Profile Edit Mode Handling - Single Instance
let profileEventListenersInitialized = false;

function initializeProfileEventListeners() {
    if (profileEventListenersInitialized) return; // Prevent multiple initialization

    const editBtn = document.getElementById('edit-profile-btn');
    const saveBtn = document.getElementById('save-profile-btn');
    const cancelBtn = document.getElementById('cancel-edit-btn');
    const form = document.getElementById('profile-form');
    const logoUpload = document.getElementById('logo-upload');
    const logoImg = document.getElementById('restaurant-logo');
    let originalFormData = {};
    let originalLogoSrc = '';

    // This function is defined in the main script block, but we need it here.
    // If it's not available, this script might run before the main one.
    // This setup assumes both scripts run in order.
    const showToast = window.showToast || function (msg, type) {
        console.log(`${type}: ${msg}`);
    }; // Store original data from the form and logo
    async function storeOriginalData() {
        // Fetch the latest data from the server to ensure our "original" state is up-to-date
        try {
            const response = await fetch('php_actions/fetch_current_restaurant_details.php');
            const data = await response.json();
            if (data.success && data.restaurant) {
                const restaurant = data.restaurant;
                // Store form data from the fetched data
                originalFormData['restaurant_name'] = restaurant.restaurant_name;
                originalFormData['owner_name'] = restaurant.owner_name;
                originalFormData['email'] = restaurant.email;
                originalFormData['phone'] = restaurant.phone;
                originalFormData['pan_no'] = restaurant.pan_no;
                originalFormData['location'] = restaurant.location;

                // Store logo source
                originalLogoSrc = restaurant.logo || 'https://placehold.co/120x120/E2E8F0/4A5568?text=Logo';
            }
        } catch (error) {
            console.error('Error storing original data:', error);
            // Don't show error toast, just log to console
        }
        // Clear the file input every time we store data
        logoUpload.value = '';
    }

    // Enable edit mode
    function enableEditMode() {
        // Store the current state before enabling edits
        storeOriginalData();

        form.querySelectorAll('input').forEach(input => {
            if (input.type !== 'file') {
                input.disabled = false;
                input.classList.remove('bg-gray-50');
            }
        });
        // Enable and show logo upload when edit mode is activated
        logoUpload.disabled = false;
        document.getElementById('logo-overlay').classList.remove('hidden');

        editBtn.classList.add('hidden');
        saveBtn.classList.remove('hidden');
        cancelBtn.classList.remove('hidden');
    }

    // Disable edit mode and revert to a locked state
    function disableEditMode() {
        form.querySelectorAll('input').forEach(input => {
            if (input.type !== 'file') {
                input.disabled = true;
                input.classList.add('bg-gray-50');
            }
        });
        // Ensure logo upload is disabled and hidden when exiting edit mode
        document.getElementById('logo-overlay').classList.add('hidden');
        logoUpload.disabled = true;
        logoUpload.value = ''; // Clear any selected file

        editBtn.classList.remove('hidden');
        saveBtn.classList.add('hidden');
        cancelBtn.classList.add('hidden');
    }

    // Restore form to the last saved state
    function restoreOriginalData() {
        form.querySelectorAll('input').forEach(input => {
            if (originalFormData[input.name]) {
                input.value = originalFormData[input.name];
            }
        });
        logoImg.src = originalLogoSrc;
        logoUpload.value = ''; // Clear any selected file
    }
    // Initialize
    (async () => {
        await storeOriginalData();
        // Ensure logo upload is disabled initially
        document.getElementById('logo-overlay').classList.add('hidden');
        logoUpload.disabled = true;
        disableEditMode();
    })();

    // Event Listeners
    editBtn.addEventListener('click', enableEditMode);

    cancelBtn.addEventListener('click', () => {
        restoreOriginalData();
        disableEditMode();
    });

    logoUpload.addEventListener('change', function (e) {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (!allowedTypes.includes(file.type)) {
                showToast('Please select a valid image file (JPG, PNG, or GIF)', 'error');
                this.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => logoImg.src = e.target.result;
            reader.readAsDataURL(file);
        }
    });

    // Handle the form submission (Save Changes)
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        try {
            const formData = new FormData(form);
            const hasLogoChange = logoUpload.files && logoUpload.files[0];

            if (hasLogoChange) {
                formData.append('logo', logoUpload.files[0]);
            }

            const response = await fetch('php_actions/update_restaurant_profile.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showToast('Profile updated successfully!', 'success');

                // Disable edit mode immediately
                disableEditMode();

                // Update the brand info in the header silently
                try {
                    await window.loadAndDisplayBrandInfo();
                    // Update our local data silently without any error messages
                    const detailsResponse = await fetch('php_actions/fetch_current_restaurant_details.php');
                    const data = await detailsResponse.json();
                    if (data.success && data.restaurant) {
                        const restaurant = data.restaurant;
                        originalFormData['restaurant_name'] = restaurant.restaurant_name;
                        originalFormData['owner_name'] = restaurant.owner_name;
                        originalFormData['email'] = restaurant.email;
                        originalFormData['phone'] = restaurant.phone;
                        originalFormData['pan_no'] = restaurant.pan_no;
                        originalFormData['location'] = restaurant.location;
                        originalLogoSrc = restaurant.logo || 'https://placehold.co/120x120/E2E8F0/4A5568?text=Logo';
                    }
                } catch (updateError) {
                    console.error('Error updating local data:', updateError);
                    // Don't show any error message to the user for this background update
                }
            } else {
                showToast(result.error || 'Failed to update profile', 'error');
                restoreOriginalData(); // Revert preview changes
                disableEditMode(); // Exit edit mode on failure
            }
        } catch (error) {
            console.error('Error updating profile:', error);
            // showToast('An error occurred while updating the profile', 'error');
            restoreOriginalData(); // Revert preview changes
            disableEditMode(); // Exit edit mode on failure
        }
    });

    // Set flag to prevent multiple initialization
    profileEventListenersInitialized = true;
}

document.addEventListener('DOMContentLoaded', () => {
    // Initialize Lucide icons
    lucide.createIcons();

    // Initialize reports when the reports section is shown
    const reportsSection = document.getElementById('reports-content');
    const reportsTrigger = document.querySelector('button[data-section="reports"]');

    if (reportsTrigger && reportsSection) {
        reportsTrigger.addEventListener('click', function () {
            // Small delay to ensure DOM is ready
            setTimeout(() => {
                if (!reportsSection.classList.contains('hidden')) {
                    initializeReports();
                }
            }, 100);
        });
    }

    // Notification System Elements
    const notificationButton = document.getElementById('notification-button');
    const notificationDropdownMenu = document.getElementById('notification-dropdown-menu');
    const notificationBadge = document.getElementById('notification-badge');

    // Notification System Functions
    let isNotificationDropdownOpen = false;

    async function fetchNotifications() {
        try {
            const response = await fetch('php_actions/fetch_notifications.php');
            const data = await response.json();

            if (data.success) {
                updateNotificationBadge(data.unread_count);
                if (isNotificationDropdownOpen) {
                    renderNotifications(data.notifications);
                }
                return data.notifications;
            }
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
        return [];
    }

    function updateNotificationBadge(count) {
        if (count > 0) {
            notificationBadge.textContent = count > 99 ? '99+' : count;
            notificationBadge.classList.remove('hidden');
        } else {
            notificationBadge.classList.add('hidden');
        }
    }

    function renderNotifications(notifications) {
        if (!notificationDropdownMenu) return;

        if (notifications.length === 0) {
            notificationDropdownMenu.innerHTML = `
                    <div class="py-4 px-6 text-center text-gray-500">
                        No notifications
                    </div>`;
            return;
        }

        const notificationsList = notifications.map((notification, index) => `
                <div class="notification-item bg-gray-50 hover:bg-blue-50 p-4 border border-gray-200 rounded-lg shadow-sm ${index === 0 ? 'mt-2' : ''} mb-2 mx-2 cursor-pointer"
                     data-notification-id="${notification.id}"
                     data-order-id="${notification.order_id}"
                     data-order-status="${notification.order_status}">
                    <div class="flex items-start">
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-gray-900">${notification.title}</h4>
                            <p class="text-sm text-gray-600 mt-1">${notification.message}</p>
                            <p class="text-xs text-gray-400 mt-1">${notification.created_at}</p>
                        </div>
                        ${!notification.is_read ? `
                        <button class="mark-read-btn ml-2 text-blue-600 hover:text-blue-800 text-xs">
                            Mark as read
                        </button>` : ''}
                    </div>
                </div>
            `).join('');

        notificationDropdownMenu.innerHTML = `
                <div class="max-h-96 overflow-y-auto">
                    ${notificationsList}
                </div>`;

        // Add click handlers for notification items
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', async (e) => {
                // If clicked on mark as read button
                if (e.target.classList.contains('mark-read-btn')) {
                    e.stopPropagation(); // Prevent opening the order details
                    await markNotificationAsRead(item.dataset.notificationId);
                    return;
                }

                // Handle order details click
                const orderId = item.dataset.orderId;
                if (orderId) {
                    await markNotificationAsRead(item.dataset.notificationId);
                    openOrderDetailsModal(orderId);
                }
            });
        });
    }

    async function markNotificationAsRead(notificationId) {
        try {
            const formData = new FormData();
            formData.append('notification_id', notificationId);

            const response = await fetch('php_actions/mark_notification_read.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            if (data.success) {
                // Refresh notifications
                await fetchNotifications();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    // Toggle notification dropdown
    if (notificationButton) {
        notificationButton.addEventListener('click', async (e) => {
            e.stopPropagation();
            isNotificationDropdownOpen = !isNotificationDropdownOpen;
            if (isNotificationDropdownOpen) {
                notificationDropdownMenu.classList.remove('hidden');
                const notifications = await fetchNotifications();
                renderNotifications(notifications);
            } else {
                notificationDropdownMenu.classList.add('hidden');
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (isNotificationDropdownOpen && !notificationButton.contains(e.target) && !notificationDropdownMenu.contains(e.target)) {
                isNotificationDropdownOpen = false;
                notificationDropdownMenu.classList.add('hidden');
            }
        });
    }

    // Fetch notifications periodically
    fetchNotifications(); // Initial fetch
    setInterval(fetchNotifications, 30000); // Refresh every 30 seconds

    // Staff search and filter functionality
    const staffSearch = document.getElementById('staff-search');
    const staffRoleFilter = document.getElementById('staff-role-filter');
    const staffStatusFilter = document.getElementById('staff-status-filter');

    if (staffSearch) {
        staffSearch.addEventListener('input', () => {
            fetchAndDisplayStaff();
        });
    }

    if (staffRoleFilter) {
        staffRoleFilter.addEventListener('change', () => {
            fetchAndDisplayStaff();
        });
    }

    if (staffStatusFilter) {
        staffStatusFilter.addEventListener('change', () => {
            fetchAndDisplayStaff();
        });
    }

    // Initialize any open section based on URL hash
    const hash = window.location.hash.replace('#', '');
    if (hash === 'reports') {
        document.querySelector('button[data-section="reports"]').click();
    }

    // Staff Management Functions
    let currentStaffId = null;

    // Make fetchAndDisplayStaff globally accessible
    window.fetchAndDisplayStaff = async function () {
        const staffTableBody = document.getElementById('staff-table-body');
        if (!staffTableBody) return;

        staffTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4">Loading staff members...</td></tr>';

        try {
            const searchTerm = document.getElementById('staff-search')?.value || '';
            const roleFilter = document.getElementById('staff-role-filter')?.value || '';
            const statusFilter = document.getElementById('staff-status-filter')?.value || '';

            const queryParams = new URLSearchParams({
                search: searchTerm,
                role: roleFilter,
                status: statusFilter
            });

            const response = await fetch(`php_actions/fetch_all_staffs.php?${queryParams}`);
            const data = await response.json();

            if (!data.success) {
                throw new Error(data.error || 'Failed to fetch staff members');
            }

            if (data.staffs.length === 0) {
                staffTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-gray-500">No staff members found</td></tr>';
                return;
            }

            staffTableBody.innerHTML = data.staffs.map((staff, index) => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${index + 1}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="text-sm font-medium text-gray-900">${staff.name}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">${staff.phone}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">${staff.email}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                ${staff.role}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button data-staff-id="${staff.id}" class="staff-details-btn text-indigo-600 hover:text-indigo-900">
                                More Info
                            </button>
                        </td>
                    </tr>
                `).join('');

            // Add event listeners to the More Info buttons
            document.querySelectorAll('.staff-details-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const staffId = this.getAttribute('data-staff-id');
                    openStaffDetailsModal(staffId);
                });
            });

        } catch (error) {
            console.error('Error:', error);
            staffTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-red-500">Failed to load staff members</td></tr>';
            showToast('Failed to load staff members', 'error');
        }
    }; // Close the window.fetchAndDisplayStaff function

    // Modal Management Functions
    function openModal(modalId) {
        console.log('Opening modal:', modalId);
        const modal = document.getElementById(modalId);
        if (modal) {
            console.log('Modal found, removing hidden class');
            modal.classList.remove('hidden');
            // Force reflow
            modal.offsetHeight;
        } else {
            console.error('Modal not found:', modalId);
        }
    }

    function closeModal(modalId) {
        console.log('Closing modal:', modalId);
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('hidden');
        } else {
            console.error('Modal not found:', modalId);
        }
    }

    // Staff Edit Function - Modified to work within modal
    function editStaff(staffId) {
        console.log('editStaff called with ID:', staffId);
        // Switch to edit mode within the same modal
        switchToEditMode(staffId);
    }

    // Switch staff modal to edit mode
    async function switchToEditMode(staffId) {
        console.log('switchToEditMode called with ID:', staffId);
        try {
            // Get required elements
            const viewFooter = document.getElementById('staff-view-footer');
            const staffModalContent = document.getElementById('staff-modal-content');

            if (!viewFooter || !staffModalContent) {
                console.error('Required modal elements not found. viewFooter:', !!viewFooter, 'modalContent:', !!staffModalContent);
                return;
            }

            console.log('Found required elements, proceeding with edit mode');
            // Hide the view footer
            viewFooter.classList.add('hidden');

            // Fetch fresh staff data for editing
            const response = await fetch(`php_actions/fetch_staff_details.php?id=${staffId}`);
            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Failed to load staff details for editing');
            }

            const staff = data.staff;

            // Hide the view content and show edit form
            const modalContent = document.getElementById('staff-modal-content');
            modalContent.style.maxHeight = 'calc(100vh - 100px)';
            modalContent.innerHTML = `
            <div id="edit-staff-form-container" class="space-y-6">
                <form id="edit-staff-form" class="space-y-6">
                    <input type="hidden" name="staff_id" value="${staff.id}">

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                            Basic Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                <input type="text" name="name" value="${staff.name}" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Male" ${staff.gender === 'Male' ? 'selected' : ''}>Male</option>
                                    <option value="Female" ${staff.gender === 'Female' ? 'selected' : ''}>Female</option>
                                    <option value="Other" ${staff.gender === 'Other' ? 'selected' : ''}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="contact" class="w-5 h-5 mr-2"></i>
                            Contact Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                                <input type="tel" name="phone" value="${staff.phone}" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input type="email" name="email" value="${staff.email}" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <textarea name="address" rows="3" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">${staff.address || ''}</textarea>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="briefcase" class="w-5 h-5 mr-2"></i>
                            Professional Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                                <select name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="chef" ${staff.role === 'chef' ? 'selected' : ''}>Chef</option>
                                    <option value="waiter" ${staff.role === 'waiter' ? 'selected' : ''}>Waiter</option>
                                    <option value="delivery_staff" ${staff.role === 'delivery_staff' ? 'selected' : ''}>Delivery Staff</option>
                                    <option value="cashier" ${staff.role === 'cashier' ? 'selected' : ''}>Cashier</option>
                                    <option value="manager" ${staff.role === 'manager' ? 'selected' : ''}>Manager</option>
                                    <option value="kitchen_staff" ${staff.role === 'kitchen_staff' ? 'selected' : ''}>Kitchen Staff</option>
                                    <option value="cleaner" ${staff.role === 'cleaner' ? 'selected' : ''}>Cleaner</option>
                                    <option value="other" ${staff.role === 'other' ? 'selected' : ''}>Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Joining Date</label>
                                <input type="date" name="joining_date" value="${staff.joining_date}" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Salary</label>
                                <input type="number" name="salary" value="${staff.salary || ''}" step="0.01" min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Working Hours</label>
                                <input type="text" name="working_hours" value="${staff.working_hours || ''}" placeholder="e.g., 9am - 5pm"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="credit-card" class="w-5 h-5 mr-2"></i>
                            ID Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ID Type</label>
                                <input type="text" name="id_proof_type" value="${staff.id_proof_type || ''}" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ID Number</label>
                                <input type="text" name="id_proof_number" value="${staff.id_proof_number || ''}" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </form>

                <div class="border-t border-gray-200 p-4 bg-white rounded-b-lg">
                    <div class="flex justify-end space-x-3">
                        <button type="button" id="cancel-edit-staff-btn" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            <i data-lucide="x" class="w-4 h-4 mr-2 inline"></i>
                            Cancel
                        </button>
                        <button type="submit" id="save-staff-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <i data-lucide="save" class="w-4 h-4 mr-2 inline"></i>
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        `;

            // Refresh Lucide icons
            lucide.createIcons();

            // Set up form event listeners
            document.getElementById('cancel-edit-staff-btn').addEventListener('click', function (e) {
                e.preventDefault();
                // Show the view footer again
                document.getElementById('staff-view-footer').classList.remove('hidden');
                // Simply reopen the staff details modal to restore the view mode
                openStaffDetailsModal(staffId);
            });

            document.getElementById('save-staff-btn').addEventListener('click', async function (e) {
                e.preventDefault();
                await saveStaffChanges(staffId);
            });

        } catch (error) {
            console.error('Error switching to edit mode:', error);
            showToast('Failed to load edit form: ' + error.message, 'error');
        }
    }


    // Setup event listeners for the edit form
    function setupEditFormListeners(staffId) {
        const editForm = document.getElementById('edit-staff-form');
        const cancelBtn = document.getElementById('cancel-edit-staff-btn');
        const saveBtn = document.getElementById('save-staff-btn');

        // Handle form submission
        editForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            await saveStaffChanges(staffId);
        });

        // Handle save button click (since it's outside the form now)
        saveBtn.addEventListener('click', async function (e) {
            e.preventDefault();
            await saveStaffChanges(staffId);
        });

        // Handle cancel button - return to view mode
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                // Restore original modal height for view mode
                const modalContainer = document.getElementById('staff-modal-container');
                modalContainer.style.maxHeight = '98vh';

                // Restore scrollable content height for view mode
                const scrollableContent = modalContainer.querySelector('.overflow-y-auto');
                if (scrollableContent) {
                    scrollableContent.style.maxHeight = 'calc(98vh - 140px)';
                }

                // Show the original footer buttons again
                const modalFooter = document.querySelector('#staff-details-modal .border-t.border-gray-200.p-4');
                if (modalFooter) {
                    modalFooter.style.display = 'block';
                }

                // Switch back to view mode
                openStaffDetailsModal(staffId);
            });
        } else {
            console.error('Cancel button not found');
        }
    }

    // Save staff changes
    async function saveStaffChanges(staffId) {
        const form = document.getElementById('edit-staff-form');
        const formData = new FormData(form);
        const saveBtn = document.getElementById('save-staff-btn');

        // Disable save button and show loading state
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 mr-2 inline animate-spin"></i>Saving...';

        try {
            const response = await fetch('php_actions/update_staff.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message || 'Staff updated successfully!', 'success');

                // Close modal and refresh staff list
                closeModal('staff-details-modal');
                await fetchAndDisplayStaff();

            } else {
                throw new Error(data.message || 'Failed to update staff');
            }

        } catch (error) {
            console.error('Error saving staff changes:', error);
            showToast('Error: ' + error.message, 'error');

            // Re-enable save button
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i data-lucide="save" class="w-4 h-4 mr-2 inline"></i>Save Changes';
            lucide.createIcons();
        }
    }

    // Staff Status Change Confirmation
    function confirmStatusChange(staffId) {
        // Prevent multiple confirmations
        if (confirmStatusChange.isProcessing) return;

        const isActive = document.getElementById('staff-status-toggle-btn').dataset.active === 'true';
        const message = isActive ?
            'Are you sure you want to deactivate this staff member? This action can be reversed.' :
            'Are you sure you want to activate this staff member?';

        if (confirm(message)) {
            confirmStatusChange.isProcessing = true;
            toggleStaffStatus(staffId).finally(() => {
                confirmStatusChange.isProcessing = false;
            });
        }
    }

    // Update button appearance based on staff status
    function updateStatusButton(isActive) {
        const button = document.getElementById('staff-status-toggle-btn');
        const text = document.getElementById('staff-status-text');
        const icon = document.getElementById('staff-status-icon');

        button.dataset.active = isActive;

        if (isActive) {
            button.classList.remove('bg-green-600', 'hover:bg-green-700');
            button.classList.add('bg-red-600', 'hover:bg-red-700');
            text.textContent = 'Deactivate Staff';
            icon.setAttribute('data-lucide', 'user-x');
        } else {
            button.classList.remove('bg-red-600', 'hover:bg-red-700');
            button.classList.add('bg-green-600', 'hover:bg-green-700');
            text.textContent = 'Activate Staff';
            icon.setAttribute('data-lucide', 'user-check');
        }
        lucide.createIcons();
    }

    // Staff Status Toggle Function
    async function toggleStaffStatus(staffId) {
        // Get the current status toggle button
        const statusToggleBtn = document.getElementById('staff-status-toggle-btn');
        if (!statusToggleBtn) return;

        const isActive = statusToggleBtn.dataset.active === 'true';
        const newStatus = isActive ? '0' : '1';

        // Disable the button while processing
        statusToggleBtn.disabled = true;

        try {
            const response = await fetch(`php_actions/toggle_staff_status.php?id=${staffId}&activate=${newStatus}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                }
            });

            const data = await response.json();

            if (data.success) {
                const actionText = isActive ? 'deactivated' : 'activated';
                showToast(data.message || `Staff member ${actionText} successfully`, 'success');
                closeModal('staff-details-modal');
                // Refresh the staff list with current filters
                const searchTerm = document.getElementById('staff-search')?.value || '';
                const roleFilter = document.getElementById('staff-role-filter')?.value || '';
                const statusFilter = document.getElementById('staff-status-filter')?.value || '';
                await fetchAndDisplayStaff(); // Refresh the staff list
            } else {
                throw new Error(data.error || 'Failed to deactivate staff member');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast(error.message || 'An error occurred while deactivating staff member', 'error');
        }
    }

    async function openStaffDetailsModal(staffId) {
        currentStaffId = staffId;

        // Reset modal structure to ensure all elements are present
        const modalContainer = document.getElementById('staff-details-modal');
        modalContainer.innerHTML = `
        <style>
            /* Hide scrollbar for webkit browsers */
            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }
            /* Hide scrollbar for Firefox */
            .scrollbar-hide {
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
        </style>
        <div id="staff-modal-container" class="bg-white rounded-lg shadow-xl w-full max-w-3xl border-2 border-gray-300">
            <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-white rounded-t-lg">
                <h3 class="text-2xl font-semibold text-gray-900">Staff Information</h3>
                <button onclick="closeModal('staff-details-modal')" class="text-gray-400 hover:text-gray-500">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="overflow-y-auto scrollbar-hide" style="max-height: calc(100vh - 140px); scrollbar-width: none; -ms-overflow-style: none;">
                <div class="p-4">
                    <div id="staff-modal-loading" class="py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
                    </div>
                    <div id="staff-modal-content" class="hidden">
                        </div>
                </div>
            </div>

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
        </div> `;

        // Now get references to the newly created elements
        const modalContent = document.getElementById('staff-modal-content');
        const modalLoading = document.getElementById('staff-modal-loading');
        const editBtn = document.getElementById('edit-staff-btn');
        const statusToggleBtn = document.getElementById('staff-status-toggle-btn');

        openModal('staff-details-modal');
        modalContent.classList.add('hidden');
        modalLoading.classList.remove('hidden');

        // Set up event listeners immediately
        if (editBtn) {
            editBtn.addEventListener('click', () => {
                console.log('Edit button clicked for staff ID:', staffId);
                editStaff(staffId);
            });
        }

        if (statusToggleBtn) {
            statusToggleBtn.addEventListener('click', () => {
                console.log('Status toggle clicked for staff ID:', staffId);
                confirmStatusChange(staffId);
            });
        }

        try {
            const response = await fetch(`php_actions/fetch_staff_details.php?id=${staffId}`);
            const data = await response.json();

            if (data.success) {
                const staff = data.staff;

                // Populate the modal content
                modalContent.innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                            Basic Information
                        </h4>
                        <div class="space-y-3" id="staff-basic-info">
                            <div class="flex justify-between items-start">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Full Name</label>
                                    <p class="text-base font-semibold text-gray-900">${staff.name}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full ${staff.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                    ${staff.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Gender</label>
                                <p class="text-base text-gray-900">${staff.gender || 'Not specified'}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="contact" class="w-5 h-5 mr-2"></i>
                            Contact Details
                        </h4>
                        <div class="space-y-3" id="staff-contact-info">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Phone Number</label>
                                <p class="text-base text-gray-900">${staff.phone}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Email Address</label>
                                <p class="text-base text-gray-900">${staff.email}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Current Address</label>
                                <p class="text-base text-gray-900">${staff.address || 'Not specified'}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="briefcase" class="w-5 h-5 mr-2"></i>
                            Professional Details
                        </h4>
                        <div class="space-y-3" id="staff-professional-info">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Role</label>
                                <p class="text-base text-gray-900">${staff.role}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Joining Date</label>
                                <p class="text-base text-gray-900">${staff.joining_date}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Monthly Salary</label>
                                <p class="text-base text-gray-900">₹${staff.salary || '0'}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Working Hours</label>
                                <p class="text-base text-gray-900">${staff.working_hours || 'Not specified'}</p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-3 bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <i data-lucide="credit-card" class="w-5 h-5 mr-2"></i>
                            Identity Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="staff-id-info">
                            <div>
                                <label class="text-sm font-medium text-gray-500">ID Type</label>
                                <p class="text-base text-gray-900">${staff.id_proof_type || 'Not specified'}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">ID Number</label>
                                <p class="text-base text-gray-900">${staff.id_proof_number || 'Not specified'}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                modalLoading.classList.add('hidden');
                modalContent.classList.remove('hidden');

                // Update the status toggle button based on current staff status
                const isActive = staff.is_active === "1" || staff.is_active === true;
                updateStatusButton(isActive);

                // Set up event listeners for the buttons
                document.getElementById('edit-staff-btn').addEventListener('click', () => editStaff(staffId));
                document.getElementById('staff-status-toggle-btn').addEventListener('click', () => confirmStatusChange(staffId));

                // Refresh Lucide icons
                lucide.createIcons();
            } else {
                throw new Error(data.message || 'Failed to load staff details');
            }
        } catch (error) {
            console.error('Error fetching staff details:', error);
            modalLoading.innerHTML = `<p class="text-red-500 p-4">Failed to load staff details: ${error.message}</p>`;
        }
    }

    // Handle sidebar navigation
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', function () {
            const section = this.dataset.section;
            document.querySelectorAll('.content-section').forEach(content => {
                content.classList.add('hidden');
            });
            document.getElementById(`${section}-content`)?.classList.remove('hidden');

            // Load section-specific data
            if (section === 'reports' && !reportsSection.classList.contains('hidden')) {
                initializeReports();
            } else if (section === 'staff') {
                fetchAndDisplayStaff();
            }
        });
    });

    // Handle date controls responsiveness
    const handleDateControlsResize = () => {
        const customDateRange = document.getElementById('custom-date-range');
        if (customDateRange) {
            const viewportWidth = window.innerWidth;
            if (viewportWidth < 768) { // md breakpoint in Tailwind
                customDateRange.classList.add('flex-col');
                customDateRange.classList.remove('grid-cols-2');
            } else {
                customDateRange.classList.remove('flex-col');
                customDateRange.classList.add('grid-cols-2');
            }
        }
    };

    // Initial call and event listener for resize
    handleDateControlsResize();
    // Add resize handler
    window.addEventListener('resize', handleDateControlsResize);

    // Initialize all functionality
    initialize();
});

// Ensure all functions are available when needed
document.addEventListener('DOMContentLoaded', function () {
    if (typeof initialize === 'function') {
        initialize();
    }
});