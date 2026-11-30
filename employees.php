<?php
/**
 * Employee Management Directory
 * Medical Store Management System
 */

$page_title = 'Employees Management';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$search_query = trim($_GET['search'] ?? '');

$sql = "
    SELECT e.*, sg.grade_code, sg.grade_name, sg.hra_percentage, sg.transport_allowance, sg.medical_allowance 
    FROM employees e 
    LEFT JOIN salary_grades sg ON e.salary_grade_id = sg.id 
    WHERE 1=1
";
$params = [];
$types = "";

if (!empty($search_query)) {
    $sql .= " AND (e.employee_name LIKE ? OR e.employee_code LIKE ? OR e.designation LIKE ? OR e.department LIKE ? OR e.phone LIKE ?)";
    $like = "%" . $search_query . "%";
    $params = [$like, $like, $like, $like, $like];
    $types = "sssss";
}

$sql .= " ORDER BY e.id ASC";

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$employees_res = $stmt->get_result();

// Get salary grades for dropdown
$grades_res = $db->query("SELECT id, grade_code, grade_name, designation, department, minimum_salary, maximum_salary FROM salary_grades ORDER BY id ASC");
$salary_grades_list = [];
while ($sg = $grades_res->fetch_assoc()) {
    $salary_grades_list[] = $sg;
}

$total_employees = (int)$db->query("SELECT COUNT(*) FROM employees WHERE status = 'Active'")->fetch_row()[0];
?>

<!-- Page Header & Actions -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Pharmacy Staff & Employees</h2>
        <p>Manage pharmacist staff profiles, compensation bands, and department rosters</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="openModal('addEmployeeModal')">
            <i data-lucide="user-plus"></i>
            <span>Add New Employee</span>
        </button>
        <a href="<?= BASE_URL ?>salary_grades.php" class="btn btn-secondary">
            <i data-lucide="layers"></i>
            <span>View Salary Grades</span>
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="filter-search-card">
    <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display: flex; gap: 12px; width: 100%; align-items: center;">
        <div class="search-input-group">
            <i data-lucide="search"></i>
            <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search employee by name, code, designation, or department...">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm">
            <i data-lucide="search"></i> Search
        </button>
        <?php if (!empty($search_query)): ?>
            <a href="<?= BASE_URL ?>employees.php" class="btn btn-secondary btn-sm">Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Employees Table Card -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Employee Name & Code</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>Phone & Email</th>
                    <th>Joining Date</th>
                    <th>Salary Grade</th>
                    <th>Basic Pay</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($employees_res && $employees_res->num_rows > 0): ?>
                    <?php while ($emp = $employees_res->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($emp['employee_name']) ?></strong>
                                <div><span class="batch-pill"><?= htmlspecialchars($emp['employee_code']) ?></span></div>
                            </td>
                            <td><?= htmlspecialchars($emp['designation']) ?></td>
                            <td>
                                <span class="badge badge-secondary"><?= htmlspecialchars($emp['department']) ?></span>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($emp['phone']) ?></div>
                                <div style="font-size: 11.5px; color: var(--text-light);"><?= htmlspecialchars($emp['email']) ?></div>
                            </td>
                            <td><?= date('d M Y', strtotime($emp['joining_date'])) ?></td>
                            <td>
                                <?php if (!empty($emp['grade_code'])): ?>
                                    <span class="badge badge-info"><?= htmlspecialchars($emp['grade_code']) ?> - <?= htmlspecialchars($emp['grade_name']) ?></span>
                                <?php else: ?>
                                    <span style="color: var(--text-light); font-size: 12px;">Standard</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= CURRENCY_SYMBOL ?><?= number_format($emp['basic_salary'], 2) ?></strong>
                            </td>
                            <td>
                                <?php if ($emp['status'] === 'Active'): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php elseif ($emp['status'] === 'On Leave'): ?>
                                    <span class="badge badge-warning">On Leave</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn-action btn-action-edit" title="Edit Employee" onclick='editEmployee(<?= json_encode($emp) ?>)'>
                                        <i data-lucide="edit-3"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>php/employee_delete.php?id=<?= $emp['id'] ?>&token=<?= csrf_token() ?>" class="btn-action btn-action-delete" title="Delete Employee" onclick="return confirm('Are you sure you want to delete this employee?');">
                                        <i data-lucide="trash-2"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i data-lucide="user-x"></i>
                                </div>
                                <h4 class="empty-state-title">No Employees Found</h4>
                                <p class="empty-state-text">No employee records found. Click below to add staff.</p>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openModal('addEmployeeModal')">
                                    <i data-lucide="plus"></i> Add Employee
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Employee -->
<div class="modal-backdrop" id="addEmployeeModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3 class="modal-title">Add New Employee</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/employee_add.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" name="employee_name" class="form-control" placeholder="e.g. Dr. Rajesh Sharma" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Employee Code</label>
                        <input type="text" name="employee_code" class="form-control" placeholder="e.g. EMP-006 (Auto if empty)">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Designation <span class="required">*</span></label>
                        <input type="text" name="designation" class="form-control" placeholder="e.g. Staff Pharmacist" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Department <span class="required">*</span></label>
                        <select name="department" class="form-select" required>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Sales">Sales</option>
                            <option value="Inventory">Inventory</option>
                            <option value="Accounts">Accounts</option>
                            <option value="Administration">Administration</option>
                            <option value="Management">Management</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 9876543210" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="employee@medstore.com" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Salary Grade (G1 - G9)</label>
                        <select name="salary_grade_id" class="form-select">
                            <option value="">-- Select Grade --</option>
                            <?php foreach ($salary_grades_list as $sg): ?>
                                <option value="<?= $sg['id'] ?>">
                                    <?= htmlspecialchars($sg['grade_code']) ?> - <?= htmlspecialchars($sg['grade_name']) ?> (<?= CURRENCY_SYMBOL ?><?= number_format($sg['minimum_salary'],0) ?> - <?= CURRENCY_SYMBOL ?><?= number_format($sg['maximum_salary'],0) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Basic Monthly Salary (<?= CURRENCY_SYMBOL ?>) <span class="required">*</span></label>
                        <input type="number" step="0.01" name="basic_salary" class="form-control" placeholder="25000.00" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date of Joining <span class="required">*</span></label>
                        <input type="date" name="joining_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Employment Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="On Leave">On Leave</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Save Employee</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Employee -->
<div class="modal-backdrop" id="editEmployeeModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3 class="modal-title">Edit Employee Profile</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/employee_edit.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" id="edit_emp_id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" name="employee_name" id="edit_emp_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Employee Code <span class="required">*</span></label>
                        <input type="text" name="employee_code" id="edit_emp_code" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Designation <span class="required">*</span></label>
                        <input type="text" name="designation" id="edit_emp_designation" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Department <span class="required">*</span></label>
                        <select name="department" id="edit_emp_department" class="form-select" required>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Sales">Sales</option>
                            <option value="Inventory">Inventory</option>
                            <option value="Accounts">Accounts</option>
                            <option value="Administration">Administration</option>
                            <option value="Management">Management</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" id="edit_emp_phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" id="edit_emp_email" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Salary Grade</label>
                        <select name="salary_grade_id" id="edit_emp_grade" class="form-select">
                            <option value="">-- Select Grade --</option>
                            <?php foreach ($salary_grades_list as $sg): ?>
                                <option value="<?= $sg['id'] ?>">
                                    <?= htmlspecialchars($sg['grade_code']) ?> - <?= htmlspecialchars($sg['grade_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Basic Monthly Salary (<?= CURRENCY_SYMBOL ?>) <span class="required">*</span></label>
                        <input type="number" step="0.01" name="basic_salary" id="edit_emp_salary" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date of Joining</label>
                        <input type="date" name="joining_date" id="edit_emp_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_emp_status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="On Leave">On Leave</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Update Employee</button>
            </div>
        </form>
    </div>
</div>

<script>
function editEmployee(emp) {
    document.getElementById('edit_emp_id').value = emp.id;
    document.getElementById('edit_emp_name').value = emp.employee_name;
    document.getElementById('edit_emp_code').value = emp.employee_code;
    document.getElementById('edit_emp_designation').value = emp.designation;
    document.getElementById('edit_emp_department').value = emp.department;
    document.getElementById('edit_emp_phone').value = emp.phone;
    document.getElementById('edit_emp_email').value = emp.email;
    document.getElementById('edit_emp_grade').value = emp.salary_grade_id || '';
    document.getElementById('edit_emp_salary').value = emp.basic_salary;
    document.getElementById('edit_emp_date').value = emp.joining_date;
    document.getElementById('edit_emp_status').value = emp.status;

    openModal('editEmployeeModal');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
