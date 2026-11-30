<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Catalogue</span><h2>Medicines</h2><p>Keep compositions, pricing and reorder levels up to date.</p></div>
    <a class="btn btn-accent" href="<?= e(url('/medicines/create')) ?>"><i data-lucide="plus" aria-hidden="true"></i> Add medicine</a>
</div>

<form class="toolbar panel" method="get" action="<?= e(url('/medicines')) ?>">
    <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search name, composition or manufacturer"></div>
    <select class="input" name="category">
        <option value="0">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select class="input" name="status">
        <?php foreach (['' => 'Any stock status', 'low' => 'Low stock', 'out' => 'Out of stock', 'expiring' => 'Expiring soon', 'expired' => 'Expired batch'] as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-ghost" type="submit"><i data-lucide="filter" aria-hidden="true"></i> Apply</button>
</form>

<section class="panel" data-motion-reveal>
    <?php if ($medicines === []): ?>
        <div class="empty-state"><i data-lucide="pill" aria-hidden="true"></i><h3>No medicines found</h3><p>Try a different search or add a new medicine.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Medicine</th><th>Category</th><th>Stock</th><th class="text-right">MRP</th><th>GST</th><th>Near expiry</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($medicines as $medicine): ?>
                    <?php
                    $stock = (int) $medicine['stock'];
                    $tone = $stock === 0 ? 'danger' : ($stock <= (int) $medicine['reorder_level'] ? 'warning' : 'success');
                    ?>
                    <tr>
                        <td><strong><?= e($medicine['name']) ?></strong><small class="row-sub"><?= e((string) $medicine['generic_name']) ?></small></td>
                        <td><?= e($medicine['category_name'] ?? 'Uncategorised') ?></td>
                        <td><span class="badge badge-<?= $tone ?>"><?= $stock ?> <?= e($medicine['unit']) ?></span></td>
                        <td class="text-right"><?= e(money($medicine['mrp'])) ?></td>
                        <td><?= e((string) $medicine['gst_rate']) ?>%</td>
                        <td><?= e(format_date($medicine['next_expiry'])) ?></td>
                        <td class="text-right">
                            <div class="row-actions">
                                <a class="icon-btn" href="<?= e(url('/medicines/' . $medicine['id'] . '/edit')) ?>" aria-label="Edit <?= e($medicine['name']) ?>"><i data-lucide="pencil" aria-hidden="true"></i></a>
                                <form method="post" action="<?= e(url('/medicines/' . $medicine['id'] . '/delete')) ?>" data-confirm="Archive <?= e($medicine['name']) ?>?">
                                    <?= csrf_field() ?>
                                    <button class="icon-btn icon-danger" type="submit" aria-label="Archive <?= e($medicine['name']) ?>"><i data-lucide="archive" aria-hidden="true"></i></button>
                                </form>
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
