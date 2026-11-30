<?php
/**
 * Invoice & Billing View
 * Medical Store Management System
 */

$page_title = 'Invoice & Billing';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$invoice_num = trim($_GET['invoice'] ?? '');

// If no invoice is specified, get the most recent sale invoice
if (empty($invoice_num)) {
    $latest_res = $db->query("SELECT invoice_number FROM sales ORDER BY id DESC LIMIT 1");
    if ($latest_res && $latest_res->num_rows > 0) {
        $invoice_num = $latest_res->fetch_row()[0];
    }
}

// Fetch sale details
$sale_stmt = $db->prepare("
    SELECT s.*, 
           COALESCE(c.customer_name, 'Counter Patient') AS customer_name,
           COALESCE(c.phone, 'N/A') AS customer_phone,
           COALESCE(c.address, 'Walk-in Counter') AS customer_address,
           COALESCE(c.email, '') AS customer_email
    FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    WHERE s.invoice_number = ?
    LIMIT 1
");
$sale_stmt->bind_param("s", $invoice_num);
$sale_stmt->execute();
$sale_data = $sale_stmt->get_result()->fetch_assoc();
$sale_stmt->close();

$items = [];
if ($sale_data) {
    $item_stmt = $db->prepare("
        SELECT si.*, m.medicine_name, m.batch_number, m.category, m.manufacturer 
        FROM sale_items si
        JOIN medicines m ON si.medicine_id = m.id
        WHERE si.sale_id = ?
    ");
    $item_stmt->bind_param("i", $sale_data['id']);
    $item_stmt->execute();
    $items_res = $item_stmt->get_result();
    while ($row = $items_res->fetch_assoc()) {
        $items[] = $row;
    }
    $item_stmt->close();
}

// Fetch all invoices for invoice search dropdown
$all_invoices_res = $db->query("SELECT invoice_number, sale_date, final_amount FROM sales ORDER BY id DESC LIMIT 30");
?>

<div class="page-actions-bar no-print">
    <div class="page-title-group">
        <h2>Tax Invoice & Patient Receipt</h2>
        <p>Official computer-generated pharmacy sales bill</p>
    </div>
    <div class="page-actions">
        <!-- Invoice Switcher -->
        <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display: flex; gap: 8px;">
            <select name="invoice" class="form-select" style="min-width: 200px;" onchange="this.form.submit()">
                <?php while ($inv = $all_invoices_res->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($inv['invoice_number']) ?>" <?= ($inv['invoice_number'] === $invoice_num) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($inv['invoice_number']) ?> (<?= CURRENCY_SYMBOL ?><?= number_format($inv['final_amount'], 2) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <button type="button" class="btn btn-primary" onclick="window.print();">
            <i data-lucide="printer"></i>
            <span>Print Invoice</span>
        </button>
        <a href="<?= BASE_URL ?>sales.php" class="btn btn-secondary">
            <i data-lucide="plus"></i>
            <span>New Sale</span>
        </a>
    </div>
</div>

<?php if ($sale_data): ?>
    <!-- Printable Invoice Container -->
    <div class="card invoice-card" style="max-width: 820px; margin: 0 auto; background: #FFFFFF; border: 1px solid #CBD5E1; box-shadow: var(--shadow-md); padding: 36px 32px;">
        
        <!-- Store Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0F172A; padding-bottom: 20px; margin-bottom: 24px;">
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                    <div style="width: 34px; height: 34px; background-color: var(--primary); color: #FFFFFF; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="cross" style="width: 20px; height: 20px;"></i>
                    </div>
                    <h2 style="font-family: var(--font-heading); font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">MEDSTORE PHARMACY & HEALTHCARE</h2>
                </div>
                <div style="font-size: 12.5px; color: #475569; line-height: 1.5;">
                    101, Medical Plaza, Hospital Road, Pune - 411001<br>
                    <strong>Phone:</strong> +91 (020) 2554-9898 | <strong>Email:</strong> billing@medstore.com<br>
                    <strong>Drug License No:</strong> MH-PUN-2024-8891 | <strong>GSTIN:</strong> 27AABCM9988D1Z8
                </div>
            </div>

            <div style="text-align: right;">
                <div style="display: inline-block; background: #E0F2FE; color: #0369A1; font-weight: 800; font-size: 13px; padding: 4px 12px; border-radius: 4px; letter-spacing: 0.5px; margin-bottom: 8px;">
                    TAX INVOICE
                </div>
                <div style="font-size: 13px; color: #0F172A;"><strong>Invoice #:</strong> <span style="font-family: monospace;"><?= htmlspecialchars($sale_data['invoice_number']) ?></span></div>
                <div style="font-size: 13px; color: #475569;"><strong>Date:</strong> <?= date('d M Y', strtotime($sale_data['sale_date'])) ?></div>
                <div style="font-size: 12px; color: #64748B;"><strong>Billed By:</strong> <?= htmlspecialchars($sale_data['created_by']) ?></div>
            </div>
        </div>

        <!-- Bill To Details -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px; font-size: 13px;">
            <div>
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px;">Billed To (Patient / Customer):</span>
                <div style="font-size: 15px; font-weight: 700; color: #0F172A; margin-top: 4px;"><?= htmlspecialchars($sale_data['customer_name']) ?></div>
                <div style="color: #475569; margin-top: 2px;">Phone: <?= htmlspecialchars($sale_data['customer_phone']) ?></div>
                <?php if (!empty($sale_data['customer_email'])): ?>
                    <div style="color: #475569;">Email: <?= htmlspecialchars($sale_data['customer_email']) ?></div>
                <?php endif; ?>
            </div>
            <div>
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px;">Payment Details:</span>
                <div style="margin-top: 4px;">
                    <strong>Mode:</strong> <span class="badge badge-secondary" style="font-size: 11px;"><?= htmlspecialchars($sale_data['payment_method']) ?></span>
                </div>
                <div style="color: #475569; margin-top: 4px;"><strong>Address:</strong> <?= htmlspecialchars($sale_data['customer_address']) ?></div>
            </div>
        </div>

        <!-- Line Items Table -->
        <table class="table" style="margin-bottom: 20px; border: 1px solid #E2E8F0;">
            <thead style="background-color: #F1F5F9;">
                <tr>
                    <th style="width: 40px;">#</th>
                    <th>Particulars / Medicine</th>
                    <th>Batch</th>
                    <th>Category</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Rate (<?= CURRENCY_SYMBOL ?>)</th>
                    <th style="text-align: right;">Amount (<?= CURRENCY_SYMBOL ?>)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): ?>
                    <?php $i = 1; foreach ($items as $item): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($item['medicine_name']) ?></strong>
                                <div style="font-size: 11px; color: #64748B;"><?= htmlspecialchars($item['manufacturer']) ?></div>
                            </td>
                            <td><span class="batch-pill"><?= htmlspecialchars($item['batch_number']) ?></span></td>
                            <td><?= htmlspecialchars($item['category']) ?></td>
                            <td style="text-align: center;"><strong><?= $item['quantity'] ?></strong></td>
                            <td style="text-align: right;"><?= number_format($item['selling_price'], 2) ?></td>
                            <td style="text-align: right;"><strong><?= number_format($item['subtotal'], 2) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px; color: #64748B;">No items attached to invoice.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Total Calculation Summary -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 28px;">
            <div style="width: 280px; font-size: 13.5px;">
                <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #475569; border-bottom: 1px solid #E2E8F0;">
                    <span>Item Subtotal:</span>
                    <strong style="color: #0F172A;"><?= CURRENCY_SYMBOL ?><?= number_format($sale_data['total_amount'], 2) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #475569; border-bottom: 1px solid #E2E8F0;">
                    <span>Discount:</span>
                    <strong style="color: #16A34A;">- <?= CURRENCY_SYMBOL ?><?= number_format($sale_data['discount'], 2) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #475569; border-bottom: 1px solid #E2E8F0;">
                    <span>GST / Tax:</span>
                    <strong style="color: #0F172A;">+ <?= CURRENCY_SYMBOL ?><?= number_format($sale_data['tax'], 2) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 10px 0; font-size: 16px; font-weight: 800; color: #0F172A; border-bottom: 2px solid #0F172A;">
                    <span>Grand Total:</span>
                    <span style="font-family: var(--font-heading); color: var(--primary);"><?= CURRENCY_SYMBOL ?><?= number_format($sale_data['final_amount'], 2) ?></span>
                </div>
            </div>
        </div>

        <!-- Invoice Terms & Footer -->
        <div style="border-top: 1px solid #E2E8F0; padding-top: 16px; font-size: 11.5px; color: #64748B; display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <strong>Terms & Conditions:</strong>
                <ol style="margin: 4px 0 0 16px; padding: 0;">
                    <li>Medicines once sold can only be returned within 48 hours with original bill and packaging.</li>
                    <li>Refrigerated items and cut strips are non-returnable.</li>
                    <li>Consult your registered medical practitioner before taking prescribed drugs.</li>
                </ol>
            </div>
            <div style="text-align: center; width: 180px;">
                <div style="height: 40px;"></div>
                <div style="border-top: 1px solid #0F172A; font-weight: 700; color: #0F172A; padding-top: 4px;">Authorized Pharmacist</div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="card" style="text-align: center; padding: 60px 20px;">
        <div class="empty-state-icon" style="margin: 0 auto 16px auto;">
            <i data-lucide="file-question"></i>
        </div>
        <h3 style="font-size: 18px; font-weight: 700; color: var(--text-main);">Invoice Not Found</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">The specified invoice number does not exist or has been deleted.</p>
        <a href="<?= BASE_URL ?>sales.php" class="btn btn-primary">Go to POS Sales</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
