<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Stock control</span><h2>Inventory</h2><p>Batch level stock with expiry dates and adjustment history.</p></div>
    <a class="btn btn-accent" href="<?= e(url('/inventory/adjust')) ?>"><i data-lucide="sliders-horizontal" aria-hidden="true"></i> Adjust stock</a>
</div>

<form class="toolbar panel" method="get" action="<?= e(url('/inventory')) ?>">
    <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search medicine or batch"></div>
    <select class="input" name="status">
        <?php foreach (['' => 'All batches', 'expiring' => 'Expiring in 30 days', 'expired' => 'Expired'] as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-ghost" type="submit"><i data-lucide="filter" aria-hidden="true"></i> Apply</button>
</form>

<section class="panel" data-motion-reveal>
    <?php if ($batches === []): ?>
        <div class="empty-state"><i data-lucide="warehouse" aria-hidden="true"></i><h3>No batches found</h3><p>Record a purchase to bring stock into inventory.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th class="text-right">Available</th><th class="text-right">Cost</th><th>Supplier</th></tr></thead>
                <tbody>
                <?php foreach ($batches as $batch): ?>
                    <?php $days = days_until((string) $batch['expiry_date']); ?>
                    <tr>
                        <td><strong><?= e($batch['medicine_name']) ?></strong></td>
                        <td><?= e($batch['batch_number']) ?></td>
                        <td>
                            <?= e(format_date((string) $batch['expiry_date'])) ?>
                            <?php if ($days !== null): ?>
                                <span class="badge badge-<?= $days < 0 ? 'danger' : ($days <= 30 ? 'warning' : 'success') ?>"><?= $days < 0 ? 'expired' : $days . ' days' ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right"><?= (int) $batch['quantity_available'] ?></td>
                        <td class="text-right"><?= e(money($batch['purchase_price'])) ?></td>
                        <td><?= e($batch['supplier_name'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?= \App\Core\View::partial('partials.pagination', ['pagination' => $pagination]) ?>
</section>
