# 🌾 Hasad (حصاد)

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

> A comprehensive, full-stack web application designed to digitize agricultural land leasing, farm management, and crop trading.

---

## 📋 Table of Contents
- [About The Project](#about-the-project)
- [System Architecture](#system-architecture)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
  - [Prerequisites](#prerequisites)
  - [Installation](#installation)
- [Usage](#usage)
- [Project Documentation](#project-documentation)
- [Contact](#contact)

---

## 📖 About The Project
**Hasad** is built to bridge the gap in agricultural management by providing a centralized, digital platform that covers the entire agricultural lifecycle. From generating land lease contracts to daily farm management and finally selling harvested crops on an integrated e-commerce marketplace, Hasad streamlines operations for all stakeholders.

### Target Users:
*   **Farmers:** Manage crops, track equipment, and sell products.
*   **Agricultural Engineers:** Oversee technical tasks, manage shifts, and monitor land health.
*   **Marketplace Managers:** Handle the e-commerce operations, orders, and financial tracking.

---

## 🏗 System Architecture
The application is built using the robust **MVC (Model-View-Controller)** architecture to ensure clean code separation, scalability, and easy maintenance. It utilizes a relational database structure designed specifically to handle complex relationships between land plots, users, contracts, and marketplace inventory.

---

## ✨ Key Features

### 🛡️ Role-Based Access Control (RBAC)
- Secure authentication and authorization.
- Dedicated dashboards with specific metrics for each user role.

### 🌱 Land & Farm Management
- Register and track agricultural land plots.
- Assign daily tasks and manage operational shifts.

### 📜 Lease & Contract Management
- Automated generation of land lease contracts.
- Track contract statuses and renewal dates.

### 🚜 Equipment & Financial Tracking
- Manage farm equipment lending and returns.
- Monitor financial transactions, expenses, and revenue.

### 🛒 Integrated E-commerce Marketplace
- A dedicated storefront for trading harvested crops.
- Order management and inventory tracking.
- Automated comprehensive reporting.

---

## 💻 Tech Stack
- **Backend Framework:** Laravel (PHP)
- **Frontend:** Blade Templates, Bootstrap
- **Database:** MySQL
- **Architecture:** MVC

---

## 🚀 Getting Started
To get a local copy up and running, follow these simple steps.

### Prerequisites
Make sure you have the following installed on your machine:
- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM (for frontend assets)

### Installation

1. **Clone the repo**
   ```sh
   git clone https://github.com/Mohamed/hasad.git
   ```
2. **Navigate to the project directory**
   ```sh
   cd hasad
   ```
3. **Install PHP dependencies**
   ```sh
   composer install
   ```
4. **Install NPM packages**
   ```sh
   npm install && npm run build
   ```
5. **Set up environment variables**
   - Copy the `.env.example` file and rename it to `.env`.
   ```sh
   cp .env.example .env
   ```
   - Update the database credentials in the `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hasad_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. **Generate application key**
   ```sh
   php artisan key:generate
   ```
7. **Run database migrations and seeders**
   ```sh
   php artisan migrate --seed
   ```
8. **Start the local development server**
   ```sh
   php artisan serve
   ```
   The application will now be running on `http://localhost:8000`.

---

## 📚 Project Documentation
System design documents, including **Use Case Diagrams** and **Class Diagrams**, are maintained to ensure smooth development and scalability. 

---

## 📫 Contact
**Mohamed**

Project Link: [https://github.com/Mohamed/hasad](https://github.com/Mohamed/hasad)
