<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Invoice</span><h2><?= e($sale['invoice_number']) ?></h2><p><?= e(format_date((string) $sale['sale_date'])) ?>, <?= e(ucfirst($sale['payment_method'])) ?></p></div>
    <div class="page-actions">
        <a class="btn btn-accent" href="<?= e(url('/sales/' . $sale['id'] . '/print')) ?>"><i data-lucide="printer" aria-hidden="true"></i> Print invoice</a>
        <a class="btn btn-ghost" href="<?= e(url('/sales')) ?>"><i data-lucide="arrow-left" aria-hidden="true"></i> Sales history</a>
    </div>
</div>

<div class="invoice-grid" data-motion-reveal>
    <section class="panel">
        <div class="panel-head"><h3>Items</h3><span class="badge badge-accent"><?= count($items) ?> lines</span></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Tax</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><strong><?= e($item['medicine_name']) ?></strong><small class="row-sub"><?= e((string) $item['generic_name']) ?></small></td>
                        <td><?= e($item['batch_number'] ?? '-') ?></td>
                        <td><?= e(format_date($item['expiry_date'] ?? null)) ?></td>
                        <td class="text-right"><?= (int) $item['quantity'] ?></td>
                        <td class="text-right"><?= e(money($item['unit_price'])) ?></td>
                        <td class="text-right"><?= e(money($item['line_tax'])) ?></td>
                        <td class="text-right"><?= e(money($item['line_total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <aside class="panel note-panel">
        <h3><?= e($sale['store_name'] ?? 'MediStock Pharmacy') ?></h3>
        <p><?= e((string) ($sale['store_address'] ?? '')) ?></p>
        <p>GSTIN <?= e((string) ($sale['gst_number'] ?? '-')) ?></p>
        <hr>
        <dl class="summary-list">
            <div><dt>Customer</dt><dd><?= e($sale['customer_name'] ?? 'Walk in') ?></dd></div>
            <div><dt>Subtotal</dt><dd><?= e(money($sale['subtotal'])) ?></dd></div>
            <div><dt>Discount</dt><dd><?= e(money($sale['discount'])) ?></dd></div>
            <div><dt>Tax</dt><dd><?= e(money($sale['tax_total'])) ?></dd></div>
            <div class="grand"><dt>Grand total</dt><dd><?= e(money($sale['grand_total'])) ?></dd></div>
        </dl>
        <p class="panel-note">Recorded by <?= e($sale['created_by_name'] ?? 'Staff') ?></p>
    </aside>
</div>
