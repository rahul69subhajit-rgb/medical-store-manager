<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Records</span><h2>Sales history</h2><p>Every invoice created at the counter.</p></div>
    <a class="btn btn-accent" href="<?= e(url('/billing')) ?>"><i data-lucide="plus" aria-hidden="true"></i> New bill</a>
</div>

<form class="toolbar panel" method="get" action="<?= e(url('/sales')) ?>">
    <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search invoice or customer"></div>
    <input class="input" type="date" name="from" value="<?= e($from) ?>" aria-label="From date">
    <input class="input" type="date" name="to" value="<?= e($to) ?>" aria-label="To date">
    <button class="btn btn-ghost" type="submit"><i data-lucide="filter" aria-hidden="true"></i> Apply</button>
</form>

<section class="panel" data-motion-reveal>
    <?php if ($sales === []): ?>
        <div class="empty-state"><i data-lucide="receipt" aria-hidden="true"></i><h3>No sales found</h3><p>Try a different date range or create a bill.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th class="text-right">Items</th><th class="text-right">Total</th><th>Payment</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><strong><?= e($sale['invoice_number']) ?></strong></td>
                        <td><?= e(format_date((string) $sale['sale_date'])) ?></td>
                        <td><?= e($sale['customer_name'] ?? 'Walk in') ?></td>
                        <td class="text-right"><?= (int) $sale['item_count'] ?></td>
                        <td class="text-right"><?= e(money($sale['grand_total'])) ?></td>
                        <td><span class="badge badge-neutral"><?= e(ucfirst($sale['payment_method'])) ?></span></td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a class="icon-btn" href="<?= e(url('/sales/' . $sale['id'])) ?>" aria-label="Open invoice"><i data-lucide="eye" aria-hidden="true"></i></a>
                                <a class="icon-btn" href="<?= e(url('/sales/' . $sale['id'] . '/print')) ?>" aria-label="Print invoice"><i data-lucide="printer" aria-hidden="true"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?= \App\Core\View::partial('partials.pagination', ['pagination' => $pagination]) ?>
</section>
