<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Partners</span><h2>Suppliers</h2><p>Keep vendor contacts and tax details close to your purchase records.</p></div>
</div>

<div class="split-grid" data-motion-reveal>
    <section class="panel">
        <form class="toolbar compact" method="get" action="<?= e(url('/suppliers')) ?>">
            <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search supplier"></div>
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <?php if ($suppliers === []): ?>
            <div class="empty-state"><i data-lucide="truck" aria-hidden="true"></i><h3>No suppliers found</h3></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Supplier</th><th>Contact</th><th>Company</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($suppliers as $supplier): ?>
                        <tr>
                            <td><strong><?= e($supplier['name']) ?></strong><small class="row-sub"><?= e((string) $supplier['gst_number']) ?></small></td>
                            <td><?= e((string) $supplier['phone']) ?><small class="row-sub"><?= e((string) $supplier['email']) ?></small></td>
                            <td><?= e($supplier['company_name']) ?></td>
                            <td><span class="badge badge-<?= $supplier['is_active'] ? 'success' : 'neutral' ?>"><?= $supplier['is_active'] ? 'Active' : 'Archived' ?></span></td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a class="icon-btn" href="<?= e(url('/suppliers?edit=' . $supplier['id'])) ?>" aria-label="Edit <?= e($supplier['name']) ?>"><i data-lucide="pencil" aria-hidden="true"></i></a>
                                    <form method="post" action="<?= e(url('/suppliers/' . $supplier['id'] . '/delete')) ?>" data-confirm="Archive <?= e($supplier['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <button class="icon-btn icon-danger" type="submit" aria-label="Archive <?= e($supplier['name']) ?>"><i data-lucide="archive" aria-hidden="true"></i></button>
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
        <div class="panel-head"><h3><?= $editing === null ? 'Add supplier' : 'Edit supplier' ?></h3></div>
        <form method="post" action="<?= $editing === null ? e(url('/suppliers')) : e(url('/suppliers/' . $editing['id'])) ?>">
            <?= csrf_field() ?>
            <div class="field"><label for="name">Contact name</label><input class="input" id="name" name="name" required value="<?= e(old('name', $editing['name'] ?? '')) ?>"></div>
            <div class="field"><label for="company_name">Company</label><input class="input" id="company_name" name="company_name" value="<?= e(old('company_name', $editing['company_name'] ?? '')) ?>"></div>
            <div class="form-grid">
                <div class="field"><label for="phone">Phone</label><input class="input" id="phone" name="phone" value="<?= e(old('phone', $editing['phone'] ?? '')) ?>"></div>
                <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" value="<?= e(old('email', $editing['email'] ?? '')) ?>"></div>
            </div>
            <div class="field"><label for="gst_number">GST number</label><input class="input" id="gst_number" name="gst_number" value="<?= e(old('gst_number', $editing['gst_number'] ?? '')) ?>"></div>
            <div class="field"><label for="address">Address</label><textarea class="input" id="address" name="address" rows="2"><?= e(old('address', $editing['address'] ?? '')) ?></textarea></div>
            <?php if ($editing !== null): ?>
                <label class="check-field"><input type="checkbox" name="is_active" value="1" <?= $editing['is_active'] ? 'checked' : '' ?>> Active supplier</label>
                <a class="link-arrow" href="<?= e(url('/suppliers')) ?>">Cancel edit</a>
            <?php endif; ?>
            <button class="btn btn-accent btn-block" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save supplier</button>
        </form>
    </aside>
</div>
