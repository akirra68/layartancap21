# 🎬 LayarTancap21 - Cinema Point of Sale (POS) System

Welcome to the official repository for LayarTancap21, a comprehensive Cinema Point of Sale (POS) and Management System. This open-source project was originally developed to demonstrate the practical application of advanced Database Management System (DBMS) features in a real-world business scenario.

The system manages everything from dynamic seat reservations and ticket sales to food and beverage (F&B) inventory and managerial reporting.

---

## 🧠 System Architecture & Logic

This application is built using Native PHP, MySQL, and Bootstrap. To highlight database efficiency, the core business logic and heavy data processing are deliberately handled at the database level rather than the application layer. 

Here are the key technical highlights running behind the scenes:

### 1. Transaction Security (TCL & Pessimistic Locking)
To maintain data integrity during concurrent transactions, the system relies on Transaction Control Language (TCL). When a cashier attempts to process a ticket, the system initiates a `START TRANSACTION` and uses `FOR UPDATE` to lock the selected seat. This pessimistic locking effectively prevents double-booking if multiple cashiers select the same seat simultaneously. If the transaction is valid, it executes a `COMMIT`; if a conflict arises, it executes a `ROLLBACK`.

### 2. Database Automation via Triggers
The application avoids using PHP for routine data state updates. Instead, MySQL Triggers automatically handle the following upon a successful transaction:
*   Changing a seat's availability status to 'Occupied' (`Isi`).
*   Deducting stock automatically in the `log_stok_fnb` inventory table.
*   Recording the exact timestamp, action, and database user in the `log_audit_transaksi` table for security auditing.

### 3. Stored Procedures & Functions
Complex operations are encapsulated within the database. Custom *Stored Functions* calculate promo discounts and convert transaction totals into loyalty member points. Furthermore, core actions like processing a unified checkout or generating the Box Office report are executed simply by calling *Stored Procedures* (e.g., `CALL sp_tambah_transaksi()`).

### 4. Dashboard & Managerial Reporting
The reporting module provides real-time analytical insights, such as daily revenue trends, best-selling F&B items, and cashier performance audits. These dashboards are generated using complex SQL aggregate functions (`SUM`, `AVG`, `MAX`, `MIN`, `COUNT`) combined with multiple `JOIN` operations across our 20 integrated database tables.

---

## 🚀 How to Run on Localhost

To test or run this project on your local machine, please follow these step-by-step instructions:

### Step 1: Prerequisites
Ensure you have a local web server environment installed and running (such as XAMPP, Laragon, or MAMP). 
*   Verify that both the **Apache** and **MySQL** services are active.

### Step 2: Clone the Repository
Clone this repository to your local machine using Git, or download the ZIP file and extract it. 
*   Place the project folder inside your web server's root directory:
    *   For XAMPP: `C:\xampp\htdocs\`
    *   For Laragon: `C:\laragon\www\`

### Step 3: Database Configuration
1. Open your web browser and navigate to your database manager (usually `http://localhost/phpmyadmin`).
2. Create a new, empty database and name it exactly: **`db_cinema`**
3. Select the newly created `db_cinema` database and navigate to the **Import** tab.
4. Click "Choose File" and locate the SQL dump provided in this repository at:  
   👉 **`db/db_cinema.sql`**
5. Click **Import** (or **Go**) to execute the script. 
   *(Note: The SQL file includes dummy data and `SET FOREIGN_KEY_CHECKS=0;`, ensuring a smooth import process without relational errors).*

### Step 4: Launch the Application
Open a new tab in your web browser and navigate to your local project URL. For example:
`http://localhost/your-folder-name` 
*(Replace `your-folder-name` with the actual name of the repository folder you placed in the root directory).*

The system is now live and ready to be explored! 🍿
