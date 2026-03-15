# FoodHub - Android Food Ordering App

![Language](https://img.shields.io/badge/Language-Java-orange.svg)
![Platform](https://img.shields.io/badge/Platform-Android-brightgreen.svg)
![Architecture](https://img.shields.io/badge/Architecture-MVVM-blue.svg)
![API](https://img.shields.io/badge/API-Retrofit-red.svg)
![Notifications](https://img.shields.io/badge/Notifications-FCM-yellow.svg)

This is the official customer-facing Android application for the **FoodHub Ordering System**. It provides a clean, fast, and intuitive mobile experience for users to browse local restaurants, place orders, and track their food from preparation to delivery.

This application is the client-side component of a full-stack project and **requires the backend API to function.**

---

## 📸 Screenshots

|                     Login                     |                    Sign Up                     |                 Home Screen                  |
| :-------------------------------------------: | :--------------------------------------------: | :------------------------------------------: |
| <img src="screenshots/login.jpg" width="200"> | <img src="screenshots/signup.jpg" width="200"> | <img src="screenshots/home.jpg" width="200"> |

|                Browse & Filter                 |                 Order History                  |
| :--------------------------------------------: | :--------------------------------------------: |
| <img src="screenshots/browse.jpg" width="200"> | <img src="screenshots/orders.jpg" width="200"> |

---

## ✨ Features

- **Full User Authentication:** Secure sign-up, login, and profile management.
- **Secure Password Reset:** Multi-step "Forgot Password" flow with OTP verification.
- **Discover Restaurants:** Browse a list of all available restaurants.
- **Search & Filter:** Easily find specific menu items, categories, or restaurants.
- **Persistent Cart:** A shopping cart that remembers items (using SharedPreferences) even if the app is closed. _Note: The cart currently supports items from a single restaurant at a time._
- **Complete Ordering Workflow:** Place orders with a choice of "Cash on Delivery" or a simulated "E-wallet" payment.
- **Real-time Order Tracking:** View order history (Active, Completed, Cancelled) and receive live status updates.
- **Push Notifications:** Integrated with **Firebase Cloud Messaging (FCM)** to instantly notify users of order status changes (e.g., "Preparing," "Delivering"), even when the app is in the background.
- **Profile Management:** Users can view and update their personal information and change their password.

---

## 🛠 Tech Stack & Architecture

This application is built using native Java and follows modern Android development principles.

- **Language:** **Java**
- **Architecture:** **MVVM (Model-View-ViewModel)** to separate UI logic from business logic.
- **Networking:** **Retrofit** for making type-safe HTTP calls to the backend API.
- **JSON Parsing:** **Gson** for serializing and deserializing JSON data.
- **Image Loading:** **Glide** for efficiently loading, caching, and displaying images from the network.
- **Local Storage:** **SharedPreferences** for managing the user's login session and persisting cart data.
- **Push Notifications:** **Firebase Cloud Messaging (FCM)** for handling real-time push notifications.
- **UI/UX:** Native Android XML layouts with Material Design components.

---

## 🚀 Getting Started

To build and run this project, you will need to follow these steps.

### Prerequisites

- **Android Studio** (Latest stable version recommended)
- **Java Development Kit (JDK)**
- **An Android device or Emulator** (API Level 24+)

### ⚠️ Backend Dependency

This is a client-side application. It **will not function** on its own. It requires the **FoodHub PHP Backend** to be running and accessible via a network.

You must set up the backend server and MySQL database _before_ running this app.

### Configuration

1.  **Clone the Repository:**

    ```sh
    git clone https://github.com/HemJoshi111/online-food-ordering-system.git
    cd foodhub-project/Mobile App
    ```

2.  **Set the API Base URL:**
    You must update the API `BASE_URL` in the app's code to point to your live backend server's URL. This is likely located in a `Constants.java` or `RetrofitClient.java` file.

    ```java
    // e.g., in Constants.java
    public static final String BASE_URL = "httpss://[your-backend-api-url.com/api/](https://your-backend-api-url.com/api/)";
    ```

3.  **Add Firebase Configuration:**
    This project uses Firebase for push notifications. You must set up your own Firebase project:

    1.  Go to the [Firebase Console](httpshttpss://console.firebase.google.com/).
    2.  Create a new project and register this Android app (using its package name).
    3.  Download the `google-services.json` file.
    4.  Place this file in the **`app/`** directory of this project.

    **SECURITY NOTE:** The `google-services.json` file contains sensitive API keys and should **NEVER** be pushed to a public GitHub repository. Ensure your `.gitignore` file contains the line `google-services.json`.

4.  **Build & Run:**
    Open the `Mobile App` folder in Android Studio, let Gradle sync, and then build and run the app on your device or emulator.
