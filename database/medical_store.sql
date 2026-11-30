-- ==========================================================
-- Database: medical_store
-- Medical Store Management System
-- Compatible with MySQL 8.0+ / MariaDB (XAMPP)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `medical_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `medical_store`;

-- Disable Foreign Key checks during table creation and data import
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------
-- 1. Table structure for table `users`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'manager', 'pharmacist', 'staff') NOT NULL DEFAULT 'staff',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 2. Table structure for table `salary_grades`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `salary_grades`;
CREATE TABLE `salary_grades` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `grade_code` VARCHAR(20) NOT NULL UNIQUE,
  `grade_name` VARCHAR(100) NOT NULL,
  `designation` VARCHAR(100) NOT NULL,
  `department` ENUM('Pharmacy', 'Sales', 'Inventory', 'Accounts', 'Administration', 'Management') NOT NULL,
  `minimum_salary` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `maximum_salary` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `basic_salary_percentage` DECIMAL(5,2) NOT NULL DEFAULT 50.00,
  `hra_percentage` DECIMAL(5,2) NOT NULL DEFAULT 20.00,
  `transport_allowance` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `medical_allowance` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `other_allowance` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `overtime_allowed` ENUM('Yes', 'No') NOT NULL DEFAULT 'No',
  `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 3. Table structure for table `employees`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `employee_name` VARCHAR(100) NOT NULL,
  `employee_code` VARCHAR(50) NOT NULL UNIQUE,
  `designation` VARCHAR(100) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `joining_date` DATE NOT NULL,
  `salary_grade_id` INT NULL,
  `basic_salary` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('Active', 'Inactive', 'On Leave') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_employee_salary_grade` FOREIGN KEY (`salary_grade_id`) REFERENCES `salary_grades`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 4. Table structure for table `suppliers`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_name` VARCHAR(100) NOT NULL,
  `company_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` TEXT NOT NULL,
  `gst_number` VARCHAR(50) NULL,
  `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 5. Table structure for table `customers`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NULL,
  `address` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 6. Table structure for table `medicines`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `medicines`;
CREATE TABLE `medicines` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `medicine_name` VARCHAR(150) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `batch_number` VARCHAR(50) NOT NULL,
  `supplier_id` INT NULL,
  `purchase_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `selling_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `quantity` INT NOT NULL DEFAULT 0,
  `minimum_stock` INT NOT NULL DEFAULT 10,
  `expiry_date` DATE NOT NULL,
  `manufacturer` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `status` ENUM('In Stock', 'Low Stock', 'Out of Stock', 'Expired') NOT NULL DEFAULT 'In Stock',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_medicine_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 7. Table structure for table `sales`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_number` VARCHAR(50) NOT NULL UNIQUE,
  `customer_id` INT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `discount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `tax` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `final_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('Cash', 'Card', 'UPI') NOT NULL DEFAULT 'Cash',
  `sale_date` DATE NOT NULL,
  `created_by` VARCHAR(50) NOT NULL DEFAULT 'Admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_sale_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 8. Table structure for table `sale_items`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sale_id` INT NOT NULL,
  `medicine_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `selling_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_sale_item_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sale_item_medicine` FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 9. Table structure for table `purchases`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `purchases`;
CREATE TABLE `purchases` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_number` VARCHAR(50) NOT NULL UNIQUE,
  `supplier_id` INT NOT NULL,
  `medicine_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `purchase_price` DECIMAL(10,2) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `purchase_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_purchase_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_purchase_medicine` FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- 10. Table structure for table `purchase_items`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `purchase_items`;
CREATE TABLE `purchase_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `purchase_id` INT NOT NULL,
  `medicine_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `purchase_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_pitem_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchases`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pitem_medicine` FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Enable Foreign Key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================================
-- SAMPLE DATA INSERTIONS
-- ==========================================================

-- 1. Insert Users (Hashed with PHP password_hash() using BCRYPT)
-- Password for admin: admin123
-- Password for pharmacist: pharma123
-- Password for manager: manager123
-- Password for staff: staff123
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$jAH.YBoInioHrxpkNoJIOeQFmTEgm56tZuQIGg9TmlKHeG6HbH83G', 'admin'),
(2, 'pharmacist1', '$2y$10$5Vngt1N9I.qY.fCXQl133uUufztykQB.OQ57Zpi5HMrpSJz45kK02', 'pharmacist'),
(3, 'manager1', '$2y$10$KdOOXSPzZuCLyQRAorYafeVX46OplSHCLFDmFJVo6pXCmXId6eGZq', 'manager'),
(4, 'staff1', '$2y$10$OTEenj3nnd408uwDZy.UZOOupwhTco5iLFXd7bh8rZXBr6ypw20iK', 'staff');

-- 2. Insert Salary Grades
INSERT INTO `salary_grades` (`id`, `grade_code`, `grade_name`, `designation`, `department`, `minimum_salary`, `maximum_salary`, `basic_salary_percentage`, `hra_percentage`, `transport_allowance`, `medical_allowance`, `other_allowance`, `overtime_allowed`, `status`) VALUES
(1, 'G1', 'Trainee', 'Pharmacy Trainee', 'Pharmacy', 12000.00, 18000.00, 50.00, 15.00, 1000.00, 1000.00, 500.00, 'Yes', 'Active'),
(2, 'G2', 'Junior Staff', 'Junior Sales Associate', 'Sales', 18000.00, 25000.00, 50.00, 20.00, 1500.00, 1200.00, 800.00, 'Yes', 'Active'),
(3, 'G3', 'Staff', 'Staff Pharmacist', 'Pharmacy', 25000.00, 35000.00, 50.00, 20.00, 2000.00, 1500.00, 1000.00, 'Yes', 'Active'),
(4, 'G4', 'Senior Staff', 'Senior Pharmacist', 'Pharmacy', 35000.00, 48000.00, 50.00, 20.00, 2500.00, 2000.00, 1500.00, 'No', 'Active'),
(5, 'G5', 'Executive', 'Inventory Executive', 'Inventory', 30000.00, 45000.00, 50.00, 20.00, 2000.00, 1500.00, 1200.00, 'No', 'Active'),
(6, 'G6', 'Senior Executive', 'Accounts Officer', 'Accounts', 40000.00, 55000.00, 50.00, 25.00, 3000.00, 2000.00, 2000.00, 'No', 'Active'),
(7, 'G7', 'Assistant Manager', 'Assistant Store Manager', 'Management', 50000.00, 70000.00, 50.00, 25.00, 4000.00, 2500.00, 2500.00, 'No', 'Active'),
(8, 'G8', 'Manager', 'Store General Manager', 'Management', 70000.00, 95000.00, 50.00, 30.00, 5000.00, 3000.00, 3000.00, 'No', 'Active'),
(9, 'G9', 'Senior Manager', 'Operations Director', 'Administration', 95000.00, 140000.00, 50.00, 30.00, 6000.00, 4000.00, 4000.00, 'No', 'Active');

-- 3. Insert Employees
INSERT INTO `employees` (`id`, `employee_name`, `employee_code`, `designation`, `department`, `phone`, `email`, `joining_date`, `salary_grade_id`, `basic_salary`, `status`) VALUES
(1, 'Dr. Rajesh Sharma', 'EMP-001', 'Store General Manager', 'Management', '9876543210', 'rajesh.sharma@medstore.com', '2022-01-15', 8, 75000.00, 'Active'),
(2, 'Priya Verma', 'EMP-002', 'Senior Pharmacist', 'Pharmacy', '9876543211', 'priya.verma@medstore.com', '2022-06-01', 4, 38000.00, 'Active'),
(3, 'Amit Patel', 'EMP-003', 'Inventory Executive', 'Inventory', '9876543212', 'amit.patel@medstore.com', '2023-02-10', 5, 32000.00, 'Active'),
(4, 'Sneha Roy', 'EMP-004', 'Staff Pharmacist', 'Pharmacy', '9876543213', 'sneha.roy@medstore.com', '2023-08-20', 3, 26000.00, 'Active'),
(5, 'Vikram Singh', 'EMP-005', 'Junior Sales Associate', 'Sales', '9876543214', 'vikram.singh@medstore.com', '2024-01-05', 2, 19500.00, 'Active');

-- 4. Insert Suppliers
INSERT INTO `suppliers` (`id`, `supplier_name`, `company_name`, `phone`, `email`, `address`, `gst_number`, `status`) VALUES
(1, 'Ramesh Gupta', 'Sun Pharma Distributors', '9822011223', 'orders@sunpharma-dist.com', 'Plot 45, MIDC Industrial Area, Mumbai', '27AABCS1429B1Z1', 'Active'),
(2, 'Anil Mehra', 'Cipla Lifecare Supply', '9811099887', 'supply@ciplacare.com', 'Building 12, Okhla Phase III, New Delhi', '07AAACC2211C1Z4', 'Active'),
(3, 'Kavita Reddy', 'Dr. Reddy Supply Agency', '9844055667', 'distribution@drreddysupply.com', 'Banjara Hills Road No. 12, Hyderabad', '36AABCD9876E1ZT', 'Active'),
(4, 'Suresh Joshi', 'Abbott Healthcare Logistics', '9833077889', 'sales@abbottlogistics.com', 'Industrial Estate, Peenya, Bengaluru', '29AABCA4567F1ZP', 'Active'),
(5, 'Manoj Desai', 'Zydus Cadila Agency', '9877044332', 'zydusagency@ahmedabad.com', 'GIDC Vatva, Ahmedabad, Gujarat', '24AABCZ3344D1ZU', 'Active');

-- 5. Insert Customers
INSERT INTO `customers` (`id`, `customer_name`, `phone`, `email`, `address`) VALUES
(1, 'Rahul Deshmukh', '9890123456', 'rahul.deshmukh@gmail.com', 'Flat 402, Green Meadows, Shivajinagar, Pune'),
(2, 'Anita Kulkarni', '9881234567', 'anita.k@yahoo.com', '12B, Lake View Residency, Kothrud, Pune'),
(3, 'Sanjay Jadhav', '9870987654', 'sanjay.jadhav@outlook.com', 'Shop 4, Market Yard Road, Pune'),
(4, 'Meena Iyer', '9865432109', 'meena.iyer@gmail.com', 'A-104, Palm Grove, Baner, Pune'),
(5, 'Walk-in Customer', '9999999999', 'walkin@medstore.com', 'Counter Sales');

-- 6. Insert Medicines
INSERT INTO `medicines` (`id`, `medicine_name`, `category`, `batch_number`, `supplier_id`, `purchase_price`, `selling_price`, `quantity`, `minimum_stock`, `expiry_date`, `manufacturer`, `description`, `status`) VALUES
(1, 'Paracetamol 650mg (Dolo)', 'Tablets', 'DOL-8821', 1, 18.50, 30.00, 150, 25, '2027-12-31', 'Micro Labs Ltd', 'Antipyretic and analgesic for fever and pain relief', 'In Stock'),
(2, 'Amoxicillin 500mg (Augmentin)', 'Antibiotics', 'AUG-4519', 2, 95.00, 140.00, 80, 15, '2027-08-15', 'GlaxoSmithKline', 'Broad spectrum antibiotic for bacterial infections', 'In Stock'),
(3, 'Azithromycin 500mg (Azee)', 'Antibiotics', 'AZE-9012', 2, 70.00, 115.00, 6, 15, '2027-10-30', 'Cipla Ltd', 'Antibiotic for respiratory and throat infections', 'Low Stock'),
(4, 'Cough Syrup 100ml (Benadryl)', 'Syrups', 'BEN-3341', 4, 65.00, 98.00, 45, 10, '2026-11-20', 'Johnson & Johnson', 'Relief from cough, sore throat, and chest congestion', 'In Stock'),
(5, 'Vitamin C 500mg (Limcee)', 'Vitamins', 'LIM-7712', 4, 15.00, 26.50, 200, 30, '2028-05-10', 'Abbott Healthcare', 'Immunity booster chewable tablets', 'In Stock'),
(6, 'Pantoprazole 40mg (Pan-40)', 'Tablets', 'PAN-2209', 3, 55.00, 92.00, 110, 20, '2027-04-18', 'Alkem Laboratories', 'Proton pump inhibitor for acidity and GERD', 'In Stock'),
(7, 'Cetirizine 10mg (Cetzine)', 'Tablets', 'CET-6610', 1, 12.00, 22.00, 5, 20, '2027-09-01', 'Dr. Reddy Labs', 'Antihistamine for allergy and cold symptoms', 'Low Stock'),
(8, 'Insulin Glargine 100IU/ml (Lantus)', 'Injections', 'LAN-1102', 4, 480.00, 650.00, 25, 5, '2026-10-15', 'Sanofi India', 'Long-acting insulin injection for diabetes control', 'In Stock'),
(9, 'Povidone Iodine Ointment 20g (Betadine)', 'Ointments', 'BET-9944', 5, 38.00, 62.00, 60, 10, '2027-07-25', 'Win-Medicare', 'Antiseptic ointment for cuts and wound care', 'In Stock'),
(10, 'Ciprofloxacin Eye Drops 5ml (Ciplox)', 'Drops', 'CIP-5511', 2, 22.00, 39.00, 4, 10, '2026-03-01', 'Cipla Ltd', 'Antibacterial eye/ear drops for infections', 'Expired'),
(11, 'Omeprazole 20mg (Omez)', 'Capsules', 'OMZ-3321', 3, 35.00, 58.00, 95, 15, '2027-11-12', 'Dr. Reddy Labs', 'Capsules for gastric ulcers and acid reflux', 'In Stock'),
(12, 'Multivitamin Zinc (Becozinc)', 'Vitamins', 'BCZ-4411', 3, 28.00, 48.00, 130, 20, '2028-01-20', 'Dr. Reddy Labs', 'Daily nutritional support multivitamin capsule', 'In Stock');

-- 7. Insert Sample Purchases
INSERT INTO `purchases` (`id`, `invoice_number`, `supplier_id`, `medicine_id`, `quantity`, `purchase_price`, `total_amount`, `purchase_date`) VALUES
(1, 'PUR-2026-001', 1, 1, 200, 18.50, 3700.00, '2026-09-01'),
(2, 'PUR-2026-002', 2, 2, 100, 95.00, 9500.00, '2026-09-05'),
(3, 'PUR-2026-003', 4, 5, 250, 15.00, 3750.00, '2026-09-10'),
(4, 'PUR-2026-004', 3, 6, 150, 55.00, 8250.00, '2026-09-15');

-- 8. Insert Sample Purchase Items
INSERT INTO `purchase_items` (`id`, `purchase_id`, `medicine_id`, `quantity`, `purchase_price`, `subtotal`) VALUES
(1, 1, 1, 200, 18.50, 3700.00),
(2, 2, 2, 100, 95.00, 9500.00),
(3, 3, 5, 250, 15.00, 3750.00),
(4, 4, 6, 150, 55.00, 8250.00);

-- 9. Insert Sample Sales
INSERT INTO `sales` (`id`, `invoice_number`, `customer_id`, `total_amount`, `discount`, `tax`, `final_amount`, `payment_method`, `sale_date`, `created_by`) VALUES
(1, 'INV-2026-001', 1, 300.00, 15.00, 14.25, 299.25, 'UPI', '2026-09-20', 'admin'),
(2, 'INV-2026-002', 2, 560.00, 20.00, 27.00, 567.00, 'Card', '2026-09-21', 'pharmacist1'),
(3, 'INV-2026-003', 3, 196.00, 0.00, 9.80, 205.80, 'Cash', '2026-09-22', 'admin');

-- 10. Insert Sample Sale Items
INSERT INTO `sale_items` (`id`, `sale_id`, `medicine_id`, `quantity`, `selling_price`, `subtotal`) VALUES
(1, 1, 1, 5, 30.00, 150.00),
(2, 1, 5, 5, 26.50, 132.50),
(3, 2, 2, 4, 140.00, 560.00),
(4, 3, 4, 2, 98.00, 196.00);
