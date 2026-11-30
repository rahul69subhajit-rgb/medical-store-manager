USE medical_store;

INSERT INTO categories (category_name, description, status) VALUES
('Tablets', 'Tablets and pain relief', 'Active'),
('Capsules', 'Capsule-based medicines', 'Active'),
('Syrups', 'Liquid medicines', 'Active'),
('Injections', 'Injectable treatments', 'Active'),
('Creams', 'Cream preparations', 'Active'),
('Ointments', 'Topical ointments', 'Active'),
('Drops', 'Drop-based products', 'Active'),
('Powders', 'Powdered products', 'Active'),
('General', 'General health products', 'Active');

INSERT INTO suppliers (supplier_name, company_name, phone, email, address, city, state, gst_number, status) VALUES
('Ravi Sharma', 'MedLife Traders', '9876543210', 'ravi@medlifetraders.com', '12 Market Road', 'Delhi', 'Delhi', '07ABCDE1234F1Z5', 'Active'),
('Anita Verma', 'Prime Pharma Supply', '9988776655', 'anita@primepharma.in', '18 Wellness Lane', 'Jaipur', 'Rajasthan', '08FGHIJ5678K2Z6', 'Active'),
('Sanjay Kumar', 'CityCare Distribution', '9123456780', 'sanjay@citycare.in', '22 Green Park', 'Mumbai', 'Maharashtra', '27LMNOP9012L3Z7', 'Active'),
('Pooja Nair', 'CarePoint Labs', '9898989898', 'pooja@carepointlabs.in', '9 Hospital Street', 'Bengaluru', 'Karnataka', '29QRSTU3456M4Z8', 'Active');

INSERT INTO customers (customer_name, phone, email, address, gender, date_of_birth, status) VALUES
('Rahul Mehta', '9876501234', 'rahul.mehta@gmail.com', '34 Rose Avenue, Delhi', 'Male', '1990-05-12', 'Active'),
('Priya Sharma', '9123456789', 'priya.sharma@gmail.com', '11 Lotus Lane, Jaipur', 'Female', '1995-08-20', 'Active'),
('Anil Gupta', '9988123456', 'anil.gupta@gmail.com', '21 Station Road, Mumbai', 'Male', '1988-11-04', 'Active'),
('Neha Singh', '9654321987', 'neha.singh@gmail.com', '56 Green Colony, Lucknow', 'Female', '1993-02-15', 'Active'),
('Vivek Patil', '9444456677', 'vivek.patil@gmail.com', '78 Market Street, Pune', 'Male', '1986-09-09', 'Active'),
('Sara Khan', '9787654321', 'sara.khan@gmail.com', '12 Garden Road, Ahmedabad', 'Female', '1998-04-25', 'Active');

INSERT INTO salary_grades (grade_code, grade_name, designation, department, minimum_salary, maximum_salary, basic_salary_percentage, hra_percentage, transport_allowance, medical_allowance, other_allowance, overtime_allowed, status) VALUES
('G1', 'Junior Assistant', 'Junior Assistant', 'Administration', 18000, 25000, 70, 15, 1500, 800, 1000, 'Yes', 'Active'),
('G2', 'Sales Assistant', 'Sales Assistant', 'Sales', 22000, 32000, 72, 16, 1800, 900, 1200, 'Yes', 'Active'),
('G3', 'Pharmacy Assistant', 'Pharmacy Assistant', 'Pharmacy', 26000, 38000, 75, 18, 2000, 1000, 1500, 'Yes', 'Active'),
('G4', 'Pharmacist', 'Pharmacist', 'Pharmacy', 35000, 52000, 78, 20, 2200, 1200, 1800, 'Yes', 'Active'),
('G5', 'Senior Pharmacist', 'Senior Pharmacist', 'Pharmacy', 44000, 65000, 80, 22, 2500, 1400, 2200, 'Yes', 'Active');

INSERT INTO users (username, password, full_name, email, phone, role, status) VALUES
('admin', '$2y$10$uhrZH2LVQBDKiiWRB48moOQtNyf5ojcIAPbeqJHSpSaSiXwZzsgb.', 'Admin User', 'admin@medicalstore.com', '9876543210', 'Admin', 'Active'),
('pharmacist', '$2y$10$77xJ50pKDWyh9PcIcRPFUupSTJ5vVZKLZCIvh1a4A7vvmji4892Ii', 'Pharmacist User', 'pharmacist@medicalstore.com', '9988776655', 'Pharmacist', 'Active'),
('sales', '$2y$10$mDlTVQqNbQnDP72BnMr1O.qQ0u/zYCqgI3l/OBA.63CNs4Cj2Jlmy', 'Sales User', 'sales@medicalstore.com', '9898989898', 'Sales Staff', 'Active');

INSERT INTO employees (employee_code, employee_name, email, phone, address, department, designation, salary_grade_id, joining_date, basic_salary, status) VALUES
('EMP001', 'Amit Sharma', 'amit@medicalstore.com', '9876501111', 'Delhi', 'Pharmacy', 'Pharmacist', 4, '2022-01-10', 42000, 'Active'),
('EMP002', 'Sonia Verma', 'sonia@medicalstore.com', '9876502222', 'Jaipur', 'Operations', 'Store Supervisor', 3, '2021-06-20', 30000, 'Active'),
('EMP003', 'Rohit Nair', 'rohit@medicalstore.com', '9876503333', 'Bengaluru', 'Sales', 'Sales Assistant', 2, '2023-03-05', 26000, 'Active');

INSERT INTO medicines (medicine_code, medicine_name, generic_name, category_id, supplier_id, batch_number, purchase_price, selling_price, stock_quantity, minimum_stock, manufacture_date, expiry_date, unit, description, status) VALUES
('MED-001', 'Paracetamol 500mg', 'Paracetamol', 1, 1, 'PAR-2025-A', 2.50, 4.50, 180, 50, '2024-01-10', '2026-12-15', 'Strip', 'Pain relief medicine', 'Active'),
('MED-002', 'Amoxicillin 250mg', 'Amoxicillin', 2, 2, 'AMX-2025-B', 14.00, 22.50, 80, 25, '2024-02-12', '2026-09-10', 'Strip', 'Antibiotic tablets', 'Active'),
('MED-003', 'Cough Syrup', 'Dextromethorphan', 3, 3, 'COU-2025-C', 35.00, 54.00, 60, 20, '2024-03-15', '2027-03-01', 'Bottle', 'Cough suppressant syrup', 'Active'),
('MED-004', 'Vitamin C', 'Ascorbic Acid', 9, 4, 'VIT-2025-D', 8.00, 14.00, 220, 60, '2024-04-20', '2027-04-20', 'Bottle', 'Vitamin supplement', 'Active'),
('MED-005', 'Insulin Glargine', 'Insulin', 4, 2, 'INS-2025-E', 180.00, 260.00, 45, 20, '2024-05-05', '2026-08-15', 'Box', 'Long-acting insulin', 'Active');

INSERT INTO purchases (invoice_number, supplier_id, purchase_date, subtotal, tax, discount, grand_total, payment_method, notes, created_by) VALUES
('PUR-1001', 1, '2025-01-10', 500, 25, 0, 525, 'Cash', 'Regular replenishment', 1),
('PUR-1002', 2, '2025-01-15', 720, 36, 20, 736, 'Bank Transfer', 'Antibiotic supply', 1),
('PUR-1003', 3, '2025-01-25', 640, 32, 0, 672, 'UPI', 'Seasonal stock', 1);

INSERT INTO purchase_items (purchase_id, medicine_id, batch_number, quantity, purchase_price, selling_price, expiry_date, subtotal) VALUES
(1, 1, 'PAR-2025-A', 100, 2.50, 4.50, '2026-12-15', 250),
(1, 2, 'AMX-2025-B', 40, 14.00, 22.50, '2026-09-10', 560),
(2, 3, 'COU-2025-C', 30, 35.00, 54.00, '2027-03-01', 1050),
(3, 4, 'VIT-2025-D', 80, 8.00, 14.00, '2027-04-20', 640);

INSERT INTO sales (invoice_number, customer_id, sale_date, subtotal, tax, discount, grand_total, payment_method, payment_status, created_by) VALUES
('INV-2001', 1, '2025-01-05', 110, 5.50, 0, 115.50, 'Cash', 'Paid', 1),
('INV-2002', 2, '2025-01-07', 210, 10.50, 0, 220.50, 'UPI', 'Paid', 1),
('INV-2003', 3, '2025-01-12', 160, 8, 0, 168, 'Card', 'Paid', 1),
('INV-2004', 4, '2025-01-18', 420, 21, 0, 441, 'Bank Transfer', 'Paid', 1);

INSERT INTO sale_items (sale_id, medicine_id, quantity, selling_price, purchase_price, subtotal) VALUES
(1, 1, 10, 4.50, 2.50, 45),
(1, 2, 4, 22.50, 14.00, 90),
(2, 3, 3, 54.00, 35.00, 162),
(2, 4, 5, 14.00, 8.00, 70),
(3, 5, 1, 260.00, 180.00, 260),
(4, 1, 25, 4.50, 2.50, 112.50);
