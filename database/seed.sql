-- MediStock seed data for NeonDB.
-- Adds the default admin (admin@medistock.com / admin@123, bcrypt hashed),
-- one staff account, and realistic sample pharmacy data for demo use.

BEGIN;

INSERT INTO users (id, name, email, password_hash, role, is_active) OVERRIDING SYSTEM VALUE VALUES
    (1, 'Store Admin', 'admin@medistock.com', '$2y$10$iuGAzPqED2L0AdjbHuLv9OP2yY8h0Pfa919Y1snGuJtSfCp4CblUG', 'admin', TRUE),
    (2, 'Priya Sharma', 'staff@medistock.com', '$2y$10$Yh2nN62Of6.TJEH73RXBL.QH5ZCnBKLYN2RFPbWhUdvSMjiStOA8K', 'staff', TRUE);
SELECT setval(pg_get_serial_sequence('users', 'id'), (SELECT MAX(id) FROM users));

INSERT INTO settings (id, store_name, store_address, store_phone, store_email, gst_number, drug_license_no, default_gst_rate) VALUES
    (1,
     'MediStock Pharmacy',
     E'Shop 12, Sai Complex, FC Road\nShivajinagar, Pune, Maharashtra 411005',
     '+91 98220 12345',
     'care@medistock.example',
     '27ABCDE1234F1Z5',
     'MH-PUN-20B-114572',
     5.00);

INSERT INTO categories (id, name, description) OVERRIDING SYSTEM VALUE VALUES
    (1, 'Analgesics', 'Pain relief and fever management'),
    (2, 'Antibiotics', 'Bacterial infection treatment'),
    (3, 'Gastrointestinal', 'Acidity, digestion and gut health'),
    (4, 'Vitamins and Supplements', 'Daily nutrition and immunity'),
    (5, 'Respiratory', 'Cough, cold, asthma and allergy'),
    (6, 'Cardiac and Diabetes', 'Chronic condition management'),
    (7, 'Dermatology', 'Skin care and antiseptics'),
    (8, 'Ophthalmic', 'Eye and ear care'),
    (9, 'First Aid', 'ORS, antiseptics and essentials');
SELECT setval(pg_get_serial_sequence('categories', 'id'), (SELECT MAX(id) FROM categories));

INSERT INTO suppliers (id, name, company_name, phone, email, address, gst_number) OVERRIDING SYSTEM VALUE VALUES
    (1, 'Ramesh Gupta', 'Sun Pharma Distributors', '9822011223', 'orders@sunpharma-dist.example', 'Plot 45, MIDC Industrial Area, Mumbai', '27AABCS1429B1Z1'),
    (2, 'Anil Mehra', 'Cipla Lifecare Supply', '9811099887', 'supply@ciplacare.example', 'Building 12, Okhla Phase III, New Delhi', '07AAACC2211C1Z4'),
    (3, 'Kavita Reddy', 'Dr Reddy Supply Agency', '9844055667', 'distribution@drreddysupply.example', 'Banjara Hills Road No 12, Hyderabad', '36AABCD9876E1ZT'),
    (4, 'Suresh Joshi', 'Abbott Healthcare Logistics', '9833077889', 'sales@abbottlogistics.example', 'Industrial Estate, Peenya, Bengaluru', '29AABCA4567F1ZP'),
    (5, 'Manoj Desai', 'Zydus Cadila Agency', '9877044332', 'zydusagency@ahmedabad.example', 'GIDC Vatva, Ahmedabad, Gujarat', '24AABCZ3344D1ZU');
SELECT setval(pg_get_serial_sequence('suppliers', 'id'), (SELECT MAX(id) FROM suppliers));

INSERT INTO customers (id, name, phone, email, address) OVERRIDING SYSTEM VALUE VALUES
    (1, 'Rahul Deshmukh', '9890123456', 'rahul.deshmukh@example.com', 'Flat 402, Green Meadows, Shivajinagar, Pune'),
    (2, 'Anita Kulkarni', '9881234567', 'anita.k@example.com', '12B, Lake View Residency, Kothrud, Pune'),
    (3, 'Sanjay Jadhav', '9870987654', '', 'Shop 4, Market Yard Road, Pune'),
    (4, 'Meena Iyer', '9865432109', 'meena.iyer@example.com', 'A-104, Palm Grove, Baner, Pune'),
    (5, 'Walk-in Customer', '', '', 'Counter sale');
SELECT setval(pg_get_serial_sequence('customers', 'id'), (SELECT MAX(id) FROM customers));

INSERT INTO medicines (id, name, generic_name, category_id, manufacturer, unit, mrp, purchase_price, gst_rate, reorder_level, description) OVERRIDING SYSTEM VALUE VALUES
    (1, 'Dolo 650 Tablet', 'Paracetamol 650mg', 1, 'Micro Labs Ltd', 'strip', 30.00, 18.50, 5.00, 40, 'Antipyretic and analgesic for fever and mild pain'),
    (2, 'Azee 500 Tablet', 'Azithromycin 500mg', 2, 'Cipla Ltd', 'strip', 115.00, 70.00, 5.00, 15, 'Antibiotic for respiratory and throat infections'),
    (3, 'Augmentin 625 Duo Tablet', 'Amoxicillin 500mg + Clavulanic Acid', 2, 'GlaxoSmithKline', 'strip', 205.00, 148.00, 5.00, 10, 'Broad spectrum antibiotic for bacterial infections'),
    (4, 'Pan 40 Tablet', 'Pantoprazole 40mg', 3, 'Alkem Laboratories', 'strip', 92.00, 55.00, 5.00, 20, 'Proton pump inhibitor for acidity and GERD'),
    (5, 'Cetzine 10 Tablet', 'Cetirizine 10mg', 5, 'Dr Reddy Laboratories', 'strip', 22.00, 12.00, 5.00, 30, 'Antihistamine for allergy and cold symptoms'),
    (6, 'Electral ORS Sachet 21.8g', 'Oral Rehydration Salts', 9, 'FDC Ltd', 'sachet', 22.00, 14.00, 5.00, 50, 'Fluid and electrolyte replenishment'),
    (7, 'Limcee 500 Chewable', 'Vitamin C 500mg', 4, 'Abbott Healthcare', 'strip', 26.50, 15.00, 12.00, 30, 'Immunity booster chewable tablets'),
    (8, 'Becozinc Capsule', 'Multivitamin with Zinc', 4, 'Dr Reddy Laboratories', 'strip', 48.00, 28.00, 12.00, 20, 'Daily nutritional support multivitamin'),
    (9, 'Benadryl Syrup 100ml', 'Diphenhydramine', 5, 'Johnson and Johnson', 'bottle', 98.00, 65.00, 5.00, 10, 'Relief from cough, sore throat and congestion'),
    (10, 'Asthalin HFA Inhaler 200 MD', 'Salbutamol 100mcg', 6, 'Cipla Ltd', 'unit', 148.00, 105.00, 5.00, 8, 'Reliever inhaler for asthma and bronchospasm'),
    (11, 'Betadine Ointment 20g', 'Povidone Iodine 10%', 7, 'Win Medicare', 'tube', 62.00, 38.00, 12.00, 15, 'Antiseptic ointment for cuts and wound care'),
    (12, 'Ciplox Eye Drops 5ml', 'Ciprofloxacin 0.3%', 8, 'Cipla Ltd', 'bottle', 39.00, 22.00, 5.00, 12, 'Antibacterial eye drops for infections'),
    (13, 'Lantus SoloStar Pen', 'Insulin Glargine 100IU', 6, 'Sanofi India', 'vial', 650.00, 480.00, 5.00, 5, 'Long acting insulin for diabetes control'),
    (14, 'Volini Gel 30g', 'Diclofenac Diethylamine', 1, 'Sun Pharma', 'tube', 92.00, 60.00, 12.00, 12, 'Topical gel for muscle and joint pain'),
    (15, 'Digene Gel Mint 200ml', 'Antacid Suspensions', 3, 'Abbott Healthcare', 'bottle', 118.00, 82.00, 12.00, 15, 'Antacid gel for acidity and heartburn');
SELECT setval(pg_get_serial_sequence('medicines', 'id'), (SELECT MAX(id) FROM medicines));

INSERT INTO purchases (id, invoice_number, supplier_id, purchase_date, subtotal, tax_amount, total, notes, created_by) OVERRIDING SYSTEM VALUE VALUES
    (1, 'PUR-2026-0118', 1, CURRENT_DATE - 20, 18400.00, 920.00, 19320.00, 'Monthly stock inward', 1),
    (2, 'PUR-2026-0125', 2, CURRENT_DATE - 12, 13300.00, 665.00, 13965.00, 'Respiratory and antibiotic refill', 1),
    (3, 'PUR-2026-0131', 4, CURRENT_DATE - 5, 11410.00, 1369.20, 12779.20, 'Vitamin and supplement order', 1);
SELECT setval(pg_get_serial_sequence('purchases', 'id'), (SELECT MAX(id) FROM purchases));

INSERT INTO stock_batches (id, medicine_id, batch_number, expiry_date, quantity_received, quantity_available, purchase_price, supplier_id, purchase_id, received_at) OVERRIDING SYSTEM VALUE VALUES
    (1,  1, 'DOL-24A',  DATE '2027-08-31',    400, 320, 18.50, 1, 1, NOW() - INTERVAL '20 days'),
    (2,  1, 'DOL-24B',  CURRENT_DATE + 15,   300, 230, 18.20, 1, NULL, NOW() - INTERVAL '40 days'),
    (3,  2, 'AZI-2501', DATE '2027-01-31',   100, 81, 70.00, 2, 2, NOW() - INTERVAL '12 days'),
    (4,  3, 'AMX-7702', CURRENT_DATE - 18,   60, 12, 148.00, 2, NULL, NOW() - INTERVAL '90 days'),
    (5,  3, 'AMX-7715', DATE '2027-05-31',   150, 136, 148.00, 2, NULL, NOW() - INTERVAL '60 days'),
    (6,  4, 'PAN-2310', DATE '2027-04-30',   200, 186, 55.00, 1, 1, NOW() - INTERVAL '20 days'),
    (7,  4, 'PAN-2311', CURRENT_DATE + 28,   120, 94, 54.50, 1, NULL, NOW() - INTERVAL '55 days'),
    (8,  5, 'CET-6610', DATE '2027-09-30',   250, 12, 12.00, 3, NULL, NOW() - INTERVAL '75 days'),
    (9,  6, 'ORS-4410', DATE '2027-03-31',   300, 205, 14.00, 4, NULL, NOW() - INTERVAL '50 days'),
    (10, 7, 'LIM-7712', DATE '2028-05-31',   350, 292, 15.00, 4, 3, NOW() - INTERVAL '5 days'),
    (11, 8, 'BCZ-4411', DATE '2027-11-30',   220, 193, 28.00, 4, 3, NOW() - INTERVAL '5 days'),
    (12, 9, 'BEN-3341', CURRENT_DATE + 45,   80, 63, 65.00, 4, NULL, NOW() - INTERVAL '65 days'),
    (13, 10, 'AST-9915', DATE '2027-07-31',  60, 52, 105.00, 2, 2, NOW() - INTERVAL '12 days'),
    (14, 11, 'BET-9944', DATE '2027-07-31', 100, 86, 38.00, 5, NULL, NOW() - INTERVAL '70 days'),
    (15, 12, 'CIP-5511', CURRENT_DATE - 45, 30, 18, 22.00, 2, NULL, NOW() - INTERVAL '120 days'),
    (16, 12, 'CIP-5512', CURRENT_DATE + 85, 50, 41, 22.00, 2, NULL, NOW() - INTERVAL '30 days'),
    (17, 13, 'LAN-1102', CURRENT_DATE + 5,  25, 21, 480.00, 4, NULL, NOW() - INTERVAL '35 days'),
    (18, 13, 'LAN-1103', DATE '2027-01-31', 30, 27, 480.00, 4, NULL, NOW() - INTERVAL '35 days'),
    (19, 14, 'VOL-2205', DATE '2027-10-31',  90, 79, 60.00, 1, NULL, NOW() - INTERVAL '45 days'),
    (20, 15, 'DIG-3308', DATE '2027-06-30', 120, 102, 82.00, 4, NULL, NOW() - INTERVAL '48 days');
SELECT setval(pg_get_serial_sequence('stock_batches', 'id'), (SELECT MAX(id) FROM stock_batches));

INSERT INTO purchase_items (purchase_id, medicine_id, batch_id, quantity, unit_cost, line_total) VALUES
    (1, 1, 1, 400, 18.50, 7400.00),
    (1, 4, 6, 200, 55.00, 11000.00),
    (2, 2, 3, 100, 70.00, 7000.00),
    (2, 10, 13, 60, 105.00, 6300.00),
    (3, 7, 10, 350, 15.00, 5250.00),
    (3, 8, 11, 220, 28.00, 6160.00);

UPDATE purchases SET subtotal = 18400.00, tax_amount = 920.00, total = 19320.00 WHERE id = 1;
UPDATE purchases SET subtotal = 13300.00, tax_amount = 665.00, total = 13965.00 WHERE id = 2;
UPDATE purchases SET subtotal = 11410.00, tax_amount = 1369.20, total = 12779.20 WHERE id = 3;

INSERT INTO sales (id, invoice_number, customer_id, subtotal, discount, tax_total, grand_total, payment_method, sale_date, created_by, created_at) OVERRIDING SYSTEM VALUE VALUES
    (1, 'INV-2026-0361', 3, 354.00, 0.00, 42.48, 396.48, 'cash', CURRENT_DATE - 15, 1, NOW() - INTERVAL '15 days'),
    (2, 'INV-2026-0377', 2, 216.00, 5.00, 25.92, 236.92, 'card', CURRENT_DATE - 11, 1, NOW() - INTERVAL '11 days'),
    (3, 'INV-2026-0388', 1, 650.00, 0.00, 32.50, 682.50, 'cash', CURRENT_DATE - 6, 2, NOW() - INTERVAL '6 days'),
    (4, 'INV-2026-0394', 4, 308.00, 0.00, 36.96, 344.96, 'upi', CURRENT_DATE - 4, 1, NOW() - INTERVAL '4 days'),
    (5, 'INV-2026-0397', 3, 132.00, 0.00, 6.60, 138.60, 'cash', CURRENT_DATE - 2, 2, NOW() - INTERVAL '2 days'),
    (6, 'INV-2026-0399', 2, 443.00, 15.00, 22.15, 450.15, 'card', CURRENT_DATE - 1, 1, NOW() - INTERVAL '1 day'),
    (7, 'INV-2026-0401', 1, 410.00, 10.00, 20.50, 420.50, 'cash', CURRENT_DATE, 1, NOW() - INTERVAL '2 hours'),
    (8, 'INV-2026-0402', 5, 184.00, 0.00, 9.20, 193.20, 'upi', CURRENT_DATE, 2, NOW() - INTERVAL '1 hour');
SELECT setval(pg_get_serial_sequence('sales', 'id'), (SELECT MAX(id) FROM sales));

INSERT INTO sale_items (sale_id, medicine_id, batch_id, quantity, unit_price, gst_rate, line_subtotal, line_tax, line_total) VALUES
    (1, 15, 20, 3, 118.00, 12.00, 354.00, 42.48, 396.48),
    (2, 11, 14, 2, 62.00, 12.00, 124.00, 14.88, 138.88),
    (2, 14, 19, 1, 92.00, 12.00, 92.00, 11.04, 103.04),
    (3, 13, 18, 1, 650.00, 5.00, 650.00, 32.50, 682.50),
    (4, 7, 10, 8, 26.50, 12.00, 212.00, 25.44, 237.44),
    (4, 8, 11, 2, 48.00, 12.00, 96.00, 11.52, 107.52),
    (5, 5, 8, 6, 22.00, 5.00, 132.00, 6.60, 138.60),
    (6, 2, 3, 3, 115.00, 5.00, 345.00, 17.25, 362.25),
    (6, 9, 12, 1, 98.00, 5.00, 98.00, 4.90, 102.90),
    (7, 1, 2, 10, 30.00, 5.00, 300.00, 15.00, 315.00),
    (7, 6, 9, 5, 22.00, 5.00, 110.00, 5.50, 115.50),
    (8, 4, 7, 2, 92.00, 5.00, 184.00, 9.20, 193.20);

INSERT INTO stock_adjustments (medicine_id, batch_id, adjustment_type, quantity_delta, reason_code, reason, created_by, created_at) VALUES
    (12, 15, 'decrease', 6, 'expiry', 'Expired batch quarantined and returned to distributor', 1, NOW() - INTERVAL '10 days'),
    (3, 5, 'increase', 8, 'audit', 'Physical count found eight extra strips', 1, NOW() - INTERVAL '7 days');

INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, ip_address, created_at) VALUES
    (1, 'purchase.created', 'purchase', 3, '{"invoice": "PUR-2026-0131"}', '127.0.0.1', NOW() - INTERVAL '5 days'),
    (1, 'stock.adjusted', 'medicine', 12, '{"batch": "CIP-5511", "delta": -6}', '127.0.0.1', NOW() - INTERVAL '10 days'),
    (1, 'user.login', 'user', 1, NULL, '127.0.0.1', NOW() - INTERVAL '1 day'),
    (2, 'sale.created', 'sale', 8, '{"invoice": "INV-2026-0402", "total": 193.20}', '127.0.0.1', NOW() - INTERVAL '1 hour');

COMMIT;
