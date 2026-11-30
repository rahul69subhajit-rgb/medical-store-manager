<?php
/**
 * Corporate Salary Grades & Compensation Bands
 * Medical Store Management System
 */

$page_title = 'Salary Grades & Pay Bands';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$grades_res = $db->query("SELECT * FROM salary_grades ORDER BY id ASC");
?>

<!-- Page Header -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Corporate Salary Structure</h2>
        <p>Enterprise pay bands, allowance formulas, and departmental job levels (G1–G9)</p>
    </div>
</div>

<!-- Salary Grades Table Card -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="layers"></i>
            <span>Standard Compensation Bands</span>
        </h3>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Grade Code</th>
                    <th>Grade Level</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>Salary Range (Min - Max)</th>
                    <th>Allowances (HRA / Med / TA)</th>
                    <th>Overtime</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($grades_res && $grades_res->num_rows > 0): ?>
                    <?php while ($g = $grades_res->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong style="color: var(--primary); font-family: monospace; font-size: 14px;"><?= htmlspecialchars($g['grade_code']) ?></strong>
                            </td>
                            <td><strong><?= htmlspecialchars($g['grade_name']) ?></strong></td>
                            <td><?= htmlspecialchars($g['designation']) ?></td>
                            <td>
                                <span class="badge badge-secondary"><?= htmlspecialchars($g['department']) ?></span>
                            </td>
                            <td>
                                <strong><?= CURRENCY_SYMBOL ?><?= number_format($g['minimum_salary'], 0) ?></strong> - 
                                <strong><?= CURRENCY_SYMBOL ?><?= number_format($g['maximum_salary'], 0) ?></strong>
                            </td>
                            <td>
                                <div style="font-size: 12px; color: var(--text-muted);">
                                    HRA: <?= $g['hra_percentage'] ?>% | TA: <?= CURRENCY_SYMBOL ?><?= number_format($g['transport_allowance'], 0) ?> | Med: <?= CURRENCY_SYMBOL ?><?= number_format($g['medical_allowance'], 0) ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($g['overtime_allowed'] === 'Yes'): ?>
                                    <span class="badge badge-success">Eligible</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Exempt</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-success"><?= htmlspecialchars($g['status']) ?></span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
