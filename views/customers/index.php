<div class="page-head" data-motion-entrance>
    <div><span class="kicker">People</span><h2>Customers</h2><p>Contact details and purchase history for every customer.</p></div>
</div>

<div class="split-grid" data-motion-reveal>
    <section class="panel">
        <form class="toolbar compact" method="get" action="<?= e(url('/customers')) ?>">
            <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search name, phone or email"></div>
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <?php if ($customers === []): ?>
            <div class="empty-state"><i data-lucide="users" aria-hidden="true"></i><h3>No customers found</h3></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Customer</th><th>Phone</th><th class="text-right">Orders</th><th class="text-right">Spent</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><strong><?= e($customer['name']) ?></strong><small class="row-sub"><?= e((string) $customer['email']) ?></small></td>
                            <td><?= e((string) $customer['phone']) ?></td>
                            <td class="text-right"><?= (int) $customer['order_count'] ?></td>
                            <td class="text-right"><?= e(money($customer['total_spent'])) ?></td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a class="icon-btn" href="<?= e(url('/customers/' . $customer['id'] . '/history')) ?>" aria-label="History for <?= e($customer['name']) ?>"><i data-lucide="history" aria-hidden="true"></i></a>
                                    <a class="icon-btn" href="<?= e(url('/customers?edit=' . $customer['id'])) ?>" aria-label="Edit <?= e($customer['name']) ?>"><i data-lucide="pencil" aria-hidden="true"></i></a>
                                    <form method="post" action="<?= e(url('/customers/' . $customer['id'] . '/delete')) ?>" data-confirm="Delete <?= e($customer['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <button class="icon-btn icon-danger" type="submit" aria-label="Delete <?= e($customer['name']) ?>"><i data-lucide="trash-2" aria-hidden="true"></i></button>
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

    <aside class="panel form-panel side-form">
        <div class="panel-head"><h3><?= $editing === null ? 'Add customer' : 'Edit customer' ?></h3></div>
        <form method="post" action="<?= $editing === null ? e(url('/customers')) : e(url('/customers/' . $editing['id'])) ?>">
            <?= csrf_field() ?>
            <div class="field"><label for="name">Name</label><input class="input" id="name" name="name" required value="<?= e(old('name', $editing['name'] ?? '')) ?>"></div>
            <div class="form-grid">
                <div class="field"><label for="phone">Phone</label><input class="input" id="phone" name="phone" value="<?= e(old('phone', $editing['phone'] ?? '')) ?>"></div>
                <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" value="<?= e(old('email', $editing['email'] ?? '')) ?>"></div>
            </div>
            <div class="field"><label for="address">Address</label><textarea class="input" id="address" name="address" rows="2"><?= e(old('address', $editing['address'] ?? '')) ?></textarea></div>
            <?php if ($editing !== null): ?>
                <a class="link-arrow" href="<?= e(url('/customers')) ?>">Cancel edit</a>
            <?php endif; ?>
            <button class="btn btn-accent btn-block" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save customer</button>
        </form>
    </aside>
</div>
