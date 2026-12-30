# Sewago – Vehicle Rental (Feature2 - Booking and Booking Summary)
```
Note: This is only the backend features for booking and not the full system. For the  complete system, go to [here](https://github.com/TanAngelica/SewaGo-WP-Assignment/tree/main/sewago-complete-integrated)
```

## Requirements
- XAMPP (PHP 8.1+ and MySQL)
- Visual Studio Code
- phpMyAdmin


## Setup
1. Open local file, go to c:\xampp\htdocs
2. Copy the project folder into XAMPP's htdocs directory.
3. Open XAMPP Control Panel
4. Start MySQL and Apache in the XAMPP Control Panel’s Actions
5. Under MySQL, open Admin
6. A new tab is opened for local hosting
7. Click on import
8. Import the schema file (Schema_ain.sql)
9. Ensure that the database runs with no issue
10. Open new tab and type out the link http://localhost/sewago/index.php


## Back-end structure
- schema.sql – Database structure, table relationships and initial vehicle records.
- style.css – Vehicle catalogue, search form and responsive interface styling.
- config.php - Session initialization, PDO MySQL database connection and retrieve valid vehicle type and location
- confirm_payment.php - Payment method validation, database transaction management and booking status update
- index.php – Database connection, search input processing, price validation, SQL filtering, dynamic vehicle display and booking integration.
- summary.php - booking retrieval, ID generation, read-only booking summary and payment method selection interface


## Flow
Vehicle Booking Form (book.php) → HTTP POST Request → Server-Side Input & Date Validation → SQL INSERT Query → MySQL Database (bookings) → Session Booking ID Storage → Booking Summary (summary.php) → Select Payment Method → Confirmation Modal (payment-confirm.js) → AJAX POST (confirm_payment.php) → MySQL Transaction (payments & bookings update) → Booking Confirmed

## Security
Security
PDO prepared statements, session-based booking access control, database row locking, server-side input and whitelist validation, HTML output escaping, unique/foreign key database constraints, and database exception handling.

