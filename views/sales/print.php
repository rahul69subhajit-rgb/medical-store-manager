<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($sale['invoice_number']) ?></title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <style>
        body { background: var(--white); padding: 2rem; }
        .invoice-sheet { max-width: 780px; margin: 0 auto; }
        .invoice-head { display: flex; justify-content: space-between; gap: 2rem; border-bottom: 2px solid var(--navy-900); padding-bottom: 1rem; }
        .invoice-head h1 { font-size: 1.5rem; }
        .invoice-meta { text-align: right; font-size: var(--fs-sm); color: var(--ink-500); }
        .invoice-party { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin: 1.5rem 0; }
        .invoice-party h2 { font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: 0.1em; color: var(--ink-500); }
        .invoice-total { margin-left: auto; width: 280px; }
        .invoice-total div { display: flex; justify-content: space-between; padding: 0.25rem 0; }
        .invoice-total .grand { border-top: 2px solid var(--navy-900); font-weight: 700; font-size: var(--fs-lg); margin-top: 0.4rem; padding-top: 0.5rem; }
        .invoice-foot { margin-top: 2rem; border-top: 1px solid var(--ink-100); padding-top: 1rem; font-size: var(--fs-xs); color: var(--ink-500); }
        .no-print { margin-bottom: 1rem; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
<div class="invoice-sheet">
    <div class="no-print">
        <button class="btn btn-accent" type="button" onclick="window.print()"><i data-lucide="printer" aria-hidden="true"></i> Print invoice</button>
    </div>
    <header class="invoice-head">
        <div>
            <h1><?= e($sale['store_name'] ?? 'MediStock Pharmacy') ?></h1>
            <p><?= e((string) ($sale['store_address'] ?? '')) ?></p>
            <p>GSTIN <?= e((string) ($sale['gst_number'] ?? '-')) ?></p>
            <p>License <?= e((string) ($sale['drug_license_no'] ?? '-')) ?></p>
        </div>
        <div class="invoice-meta">
            <strong><?= e($sale['invoice_number']) ?></strong>
            <p><?= e(format_date((string) $sale['sale_date'])) ?></p>
            <p>Payment: <?= e(ucfirst($sale['payment_method'])) ?></p>
        </div>
    </header>
    <div class="invoice-party">
        <div><h2>Billed to</h2><strong><?= e($sale['customer_name'] ?? 'Walk in') ?></strong><p><?= e((string) ($sale['customer_address'] ?? '')) ?></p><p><?= e((string) ($sale['customer_phone'] ?? '')) ?></p></div>
        <div><h2>Recorded by</h2><strong><?= e($sale['created_by_name'] ?? 'Staff') ?></strong><p><?= e((string) ($sale['store_phone'] ?? '')) ?></p><p><?= e((string) ($sale['store_email'] ?? '')) ?></p></div>
    </div>
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Medicine</th><th>Batch</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Tax</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['medicine_name']) ?></td>
                    <td><?= e($item['batch_number'] ?? '-') ?></td>
                    <td class="text-right"><?= (int) $item['quantity'] ?></td>
                    <td class="text-right"><?= e(money($item['unit_price'])) ?></td>
                    <td class="text-right"><?= e(money($item['line_tax'])) ?></td>
                    <td class="text-right"><?= e(money($item['line_total'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="invoice-total">
        <div><span>Subtotal</span><strong><?= e(money($sale['subtotal'])) ?></strong></div>
        <div><span>Discount</span><strong><?= e(money($sale['discount'])) ?></strong></div>
        <div><span>Tax</span><strong><?= e(money($sale['tax_total'])) ?></strong></div>
        <div class="grand"><span>Grand total</span><strong><?= e(money($sale['grand_total'])) ?></strong></div>
    </div>
    <footer class="invoice-foot">Thank you for choosing <?= e($sale['store_name'] ?? 'MediStock Pharmacy') ?>. Please check your medicines before leaving the counter.</footer>
</div>
<script src="<?= e(asset('assets/vendor/lucide.min.js')) ?>"></script>
<script>if (window.lucide) { lucide.createIcons(); }</script>
</body>
</html>
