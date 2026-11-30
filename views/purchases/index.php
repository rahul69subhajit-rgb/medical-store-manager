<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Stock inward</span><h2>Purchases</h2><p>Supplier deliveries that create new stock batches.</p></div>
    <a class="btn btn-accent" href="<?= e(url('/purchases/create')) ?>"><i data-lucide="plus" aria-hidden="true"></i> New purchase</a>
</div>

<form class="toolbar panel" method="get" action="<?= e(url('/purchases')) ?>">
    <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search invoice or supplier"></div>
    <button class="btn btn-ghost" type="submit"><i data-lucide="filter" aria-hidden="true"></i> Apply</button>
</form>

<section class="panel" data-motion-reveal>
    <?php if ($purchases === []): ?>
        <div class="empty-state"><i data-lucide="package" aria-hidden="true"></i><h3>No purchases recorded</h3><p>Record a supplier delivery to add stock.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Invoice</th><th>Date</th><th>Supplier</th><th class="text-right">Subtotal</th><th class="text-right">Tax</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                <?php foreach ($purchases as $purchase): ?>
                    <tr>
                        <td><strong><?= e($purchase['invoice_number']) ?></strong></td>
                        <td><?= e(format_date((string) $purchase['purchase_date'])) ?></td>
                        <td><?= e($purchase['supplier_name']) ?></td>
                        <td class="text-right"><?= e(money($purchase['subtotal'])) ?></td>
                        <td class="text-right"><?= e(money($purchase['tax_amount'])) ?></td>
                        <td class="text-right"><?= e(money($purchase['total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?= \App\Core\View::partial('partials.pagination', ['pagination' => $pagination]) ?>
</section>
