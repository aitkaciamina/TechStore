# TechStore
A professional Full-Stack E-Commerce platform for Tech gadgets, built with PHP and MariaDB. Features a dynamic Admin Dashboard with inventory analytics and secure user authentication


##  Admin Dashboard & Management
*   **Real-time Analytics:** Visualized inventory metrics and stock levels using **Chart.js** integration.
*   **Inventory Control:** Full CRUD (Create, Read, Update, Delete) capabilities for products and categories.
*   **Automated Reporting:** One-click CSV export functionality for inventory and sales audits.
*   **User Management:** Administrative control over user roles (Admin/User) and verification status tracking.

###  Security & Architecture
*   **Role-Based Access Control (RBAC):** Strict session-based gatekeeping to protect administrative routes.
*   **Data Integrity:** Implemented with MariaDB using foreign key constraints and relational schemas.
*   **File System Management:** Automated image handling with unique filename sanitization and storage optimization (auto-deletion of orphaned assets).
*   **Secure Authentication:** Password hashing and session protection.

##  Tech Stack
*   **Backend:** PHP 8.x (PDO for secure database interactions)
*   **Frontend:** Bootstrap 5, FontAwesome, Chart.js
*   **Database:** MariaDB / SQL
*   **Dependencies:** PHPMailer (for user verification)

---

##  Preview

### Administrative Command Center
![Admin Dashboard](screenshots/dashboard.png)
*Figure 1: The main dashboard showcasing stock distribution and quick action shortcuts.*

### Product Inventory Management
![laptops](laptops.png)
![Dashboard](dashboard.png)
![Categories](categories.png)
