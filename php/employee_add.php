<?php
/**
 * Add Employee Backend Handler
 * Medical Store Management System
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();
require_role(['admin', 'manager']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Security validation failed.');
        header('Location: ' . BASE_URL . 'employees.php');
        exit;
    }

    $name = trim($_POST['employee_name'] ?? '');
    $code = trim($_POST['employee_code'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $department = trim($_POST['department'] ?? 'Pharmacy');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $joining_date = $_POST['joining_date'] ?? date('Y-m-d');
    $salary_grade_id = !empty($_POST['salary_grade_id']) ? (int)$_POST['salary_grade_id'] : null;
    $basic_salary = (float)($_POST['basic_salary'] ?? 0);
    $status = $_POST['status'] ?? 'Active';

    if (empty($code)) {
        $code = 'EMP-' . str_pad((string)rand(10, 999), 3, '0', STR_PAD_LEFT);
    }

    if (empty($name) || empty($phone) || empty($email)) {
        set_flash('error', 'Employee name, phone, and email are required.');
        header('Location: ' . BASE_URL . 'employees.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO employees (employee_name, employee_code, designation, department, phone, email, joining_date, salary_grade_id, basic_salary, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssssssids", $name, $code, $designation, $department, $phone, $email, $joining_date, $salary_grade_id, $basic_salary, $status);

    if ($stmt->execute()) {
        set_flash('success', 'Employee profile for "' . htmlspecialchars($name) . '" created.');
    } else {
        set_flash('error', 'Failed to add employee: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'employees.php');
exit;
