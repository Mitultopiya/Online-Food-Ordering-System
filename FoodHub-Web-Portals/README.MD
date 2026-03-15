# FoodHub - Web Portals & Backend API

![Language](https://img.shields.io/badge/Language-PHP-blue.svg)
![Database](https://img.shields.io/badge/Database-MySQL-orange.svg)
![Frontend](https://img.shields.io/badge/Frontend-HTML%20/%20CSS%20/%20JS-yellow.svg)
![Styling](https://img.shields.io/badge/Styling-Tailwind%20CSS-cyan.svg)
![API](https://img.shields.io/badge/API-RESTful-brightgreen.svg)

This repository contains the complete server-side code for the **FoodHub Ordering System**. This includes two main components:

1.  **A PHP RESTful API:** The central backend that handles all business logic, database interactions, and communication with the mobile app.
2.  **Two Web Portals:** Dashboards for system administrators and restaurant owners, built with PHP, HTML, CSS, and Tailwind.

---

## 📸 Screenshots

|                   Web Login                   |     Super Admin Dashboard     |     Restaurant Dashboard      |
| :-------------------------------------------: | :---------------------------: | :---------------------------: |
| <img src="screenshots/login.png" width="300"> | <img src="screenshots/super_admin_dashboard.png" width="300"> | <img src="screenshots/restaurant_admin_dashboard.png" width="300"> |

|                   Web Register                   |     Order Management          |     Profile      |
| :----------------------------------------------: | :---------------------------: | :---------------------------: |
| <img src="screenshots/register.png" width="300"> | <img src="screenshots/order_management.png" width="300"> | <img src="screenshots/profile.png" width="300"> |

---

## ✨ Features

This system is divided into two distinct web portals with role-based access control.

### 1. Super Admin Portal (Web-Based)

The Super Admin has oversight of the entire platform.

- **Restaurant Management:** View all pending restaurant applications.
- **Approval System:** Review, approve, or reject new restaurant requests.
- **System Oversight:** View comprehensive lists of all registered customers and restaurants.
- **Brand Management:** Update the platform's brand name and logo.

### 2. Restaurant Admin Portal (Web-Based)

Restaurant owners get a dedicated dashboard to manage their digital storefront.

- **Authentication:** Secure registration (with admin approval) and login.
- **Order Management:** View and update the status of incoming customer orders (e.g., "Pending" -> "Preparing").
- **Menu Management (CRUD):** Full control to create, view, update, and delete menu items and categories.
- **Profile Management:** Ability to update their own restaurant profile information.

### 3. Backend API (PHP)

- **RESTful API:** A robust API built in PHP serves as the single source of truth for both the web portals and the customer-facing Android app.
- **Security:** Implements secure password hashing using `password_hash()` (Bcrypt) and role-based access control. Uses session-based authentication for the web portals.
- **FCM Integration:** Includes backend logic to trigger Firebase Cloud Messaging push notifications for order status changes.

---

## 🛠 Tech Stack

- **Backend:** **PHP** (procedural, modular structure).
- **Database:** **MySQL** (using MySQLi prepared statements to prevent SQL injection).
- **Frontend:** **HTML5, CSS3, JavaScript**.
- **Styling:** **Tailwind CSS** for a modern, responsive, utility-first design.
- **Server:** Designed to run on a **LAMP Stack** (Linux, Apache, MySQL, PHP) or a local equivalent like **XAMPP**.
- **Dependency Management:** **Composer** for managing PHP libraries.

---

## 🚀 Getting Started

To run this project locally, you will need a PHP and MySQL server environment.

### Prerequisites

- **XAMPP** or any other LAMP/MAMP/WAMP stack.
- **Composer** (for PHP dependencies).
- A web browser.

### Installation & Configuration

1.  **Clone the Repository:**

    ```sh
    git clone https://github.com/HemJoshi111/online-food-ordering-system.git
    cd FoodHub-Web-Portals
    ```

2.  **Install Dependencies:**
    Run Composer in the project root to install any PHP libraries (if any are listed in `composer.json`).

    ```sh
    composer install
    ```

3.  **Set up the Database:**

    1.  Open **phpMyAdmin** (or your preferred MySQL tool).
    2.  Create a new database. The report suggests its name is `food_ordering_system`.
    3.  Import the `database_schema.sql` file provided in this repository to create all the necessary tables.

4.  **Configure Database Connection:**

    1.  Locate the `DB Connection/db_connect.example.php` file.
    2.  Create a **copy** of this file in the _same directory_ and name it **`db_connect.php`**.
    3.  Edit `db_connect.php` with your local database credentials. (For XAMPP, the default is typically `root` with no password).

    ```php
    <?php
    $servername = "localhost";
    $username = "root";   // Your DB username
    $password = "";        // Your DB password
    $database = "food_ordering_system"; // Your DB name

    // ... rest of the file
    ```

5.  **Run the Project:**
    1.  Move the entire `FOODHUB-WEB-PORTALS` folder into your server's root directory (e.g., `C:/xampp/htdocs/`).
    2.  Start **Apache** and **MySQL** from your XAMPP control panel.
    3.  Open your browser and navigate to `httpss://localhost/FOODHUB-WEB-PORTALS/` (or the folder name you used).
