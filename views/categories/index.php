<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Catalogue</span><h2>Categories</h2><p>Group medicines so your team can find them quickly.</p></div>
</div>

<div class="split-grid" data-motion-reveal>
    <section class="panel">
        <form class="toolbar compact" method="get" action="<?= e(url('/categories')) ?>">
            <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search categories"></div>
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <?php if ($categories === []): ?>
            <div class="empty-state"><i data-lucide="layout-grid" aria-hidden="true"></i><h3>No categories found</h3></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Name</th><th>Description</th><th class="text-right">Medicines</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><strong><?= e($category['name']) ?></strong> <?= $category['is_active'] ? '' : '<span class="badge badge-neutral">Archived</span>' ?></td>
                            <td><small class="row-sub"><?= e((string) $category['description']) ?></small></td>
                            <td class="text-right"><?= (int) $category['medicine_count'] ?></td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a class="icon-btn" href="<?= e(url('/categories?edit=' . $category['id'])) ?>" aria-label="Edit <?= e($category['name']) ?>"><i data-lucide="pencil" aria-hidden="true"></i></a>
                                    <form method="post" action="<?= e(url('/categories/' . $category['id'] . '/delete')) ?>" data-confirm="Archive <?= e($category['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <button class="icon-btn icon-danger" type="submit" aria-label="Archive <?= e($category['name']) ?>"><i data-lucide="archive" aria-hidden="true"></i></button>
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
        <div class="panel-head"><h3><?= $editing === null ? 'Add category' : 'Edit category' ?></h3></div>
        <form method="post" action="<?= $editing === null ? e(url('/categories')) : e(url('/categories/' . $editing['id'])) ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="name">Name</label>
                <input class="input" id="name" name="name" required maxlength="80" value="<?= e(old('name', $editing['name'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea class="input" id="description" name="description" rows="3"><?= e(old('description', $editing['description'] ?? '')) ?></textarea>
            </div>
            <?php if ($editing !== null): ?>
                <label class="check-field"><input type="checkbox" name="is_active" value="1" <?= $editing['is_active'] ? 'checked' : '' ?>> Active category</label>
                <a class="link-arrow" href="<?= e(url('/categories')) ?>">Cancel edit</a>
            <?php endif; ?>
            <button class="btn btn-accent btn-block" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save category</button>
        </form>
    </aside>
</div>
