# Medical Store Management System

This project is a working PHP + MySQL medical store management demo for college use.

## Features
- Login and session authentication
- Dashboard with summary cards and recent sales
- Medicine CRUD, categories, suppliers, customers, sales, purchases
- Inventory and expiry checks
- Reports and user/profile management
- Responsive design for desktop and mobile

## Setup in XAMPP
1. Install XAMPP and start Apache + MySQL.
2. Put this project inside `C:\xampp\htdocs\MedicalStoreManagement`.
3. Open phpMyAdmin and create the database `medical_store`.
4. Import `database/database.sql`.
5. Import `database/sample_data.sql`.
6. Open `http://localhost/MedicalStoreManagement/`.

## Demo credentials
- Admin: `admin` / `Admin@123`
- Pharmacist: `pharmacist` / `Pharma@123`
- Sales staff: `sales` / `Sales@123`

## Notes
- The app uses PHP PDO and password hashing.
- If MySQL is not running, login and database pages will fail.
- The project is structured for local XAMPP demonstration and can be extended further.
