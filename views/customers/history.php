<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Customer history</span><h2><?= e($customer['name']) ?></h2><p><?= e((string) $customer['phone']) ?> <?= (string) $customer['email'] !== '' ? ', ' . e($customer['email']) : '' ?></p></div>
    <a class="btn btn-ghost" href="<?= e(url('/customers')) ?>"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to customers</a>
</div>

<section class="panel" data-motion-reveal>
    <?php if ($sales === []): ?>
        <div class="empty-state"><i data-lucide="receipt" aria-hidden="true"></i><h3>No purchases recorded</h3></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Invoice</th><th>Date</th><th>Payment</th><th class="text-right">Total</th><th class="text-right">Action</th></tr></thead>
                <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><?= e($sale['invoice_number']) ?></td>
                        <td><?= e(format_date((string) $sale['sale_date'])) ?></td>
                        <td><span class="badge badge-neutral"><?= e(ucfirst($sale['payment_method'])) ?></span></td>
                        <td class="text-right"><?= e(money($sale['grand_total'])) ?></td>
                        <td class="text-right"><a class="link-arrow" href="<?= e(url('/sales/' . $sale['id'])) ?>">Open invoice <i data-lucide="arrow-right" aria-hidden="true"></i></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
