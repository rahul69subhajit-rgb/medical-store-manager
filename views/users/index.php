<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Administration</span><h2>Users and roles</h2><p>Manage who can access the workspace and its settings.</p></div>
</div>

<div class="split-grid" data-motion-reveal>
    <section class="panel">
        <form class="toolbar compact" method="get" action="<?= e(url('/users')) ?>">
            <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search users"></div>
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <?php if ($users === []): ?>
            <div class="empty-state"><i data-lucide="user-cog" aria-hidden="true"></i><h3>No users found</h3></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Last sign in</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?= e($user['name']) ?></strong><small class="row-sub"><?= e($user['email']) ?></small></td>
                            <td><span class="badge badge-<?= $user['role'] === 'admin' ? 'accent' : 'neutral' ?>"><?= e(ucfirst($user['role'])) ?></span></td>
                            <td><span class="badge badge-<?= $user['is_active'] ? 'success' : 'danger' ?>"><?= $user['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                            <td><?= e(format_date($user['last_login_at'], 'd M Y, H:i')) ?></td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a class="icon-btn" href="<?= e(url('/users?edit=' . $user['id'])) ?>" aria-label="Edit <?= e($user['name']) ?>"><i data-lucide="pencil" aria-hidden="true"></i></a>
                                    <form method="post" action="<?= e(url('/users/' . $user['id'] . '/delete')) ?>" data-confirm="Delete <?= e($user['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <button class="icon-btn icon-danger" type="submit" aria-label="Delete <?= e($user['name']) ?>"><i data-lucide="trash-2" aria-hidden="true"></i></button>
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
        <div class="panel-head"><h3><?= $editing === null ? 'Add user' : 'Edit user' ?></h3></div>
        <form method="post" action="<?= $editing === null ? e(url('/users')) : e(url('/users/' . $editing['id'])) ?>">
            <?= csrf_field() ?>
            <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" required value="<?= e(old('name', $editing['name'] ?? '')) ?>"></div>
            <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" required value="<?= e(old('email', $editing['email'] ?? '')) ?>"></div>
            <div class="field"><label for="role">Role</label>
                <select class="input" id="role" name="role">
                    <option value="staff" <?= old('role', $editing['role'] ?? 'staff') === 'staff' ? 'selected' : '' ?>>Staff</option>
                    <option value="admin" <?= old('role', $editing['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="field"><label for="password"><?= $editing === null ? 'Password' : 'New password (leave blank to keep)' ?></label>
                <input class="input" id="password" name="password" type="password" <?= $editing === null ? 'required minlength="8"' : 'minlength="8"' ?> autocomplete="new-password">
                <span class="hint">At least 8 characters.</span>
            </div>
            <label class="check-field"><input type="checkbox" name="is_active" value="1" <?= $editing === null || $editing['is_active'] ? 'checked' : '' ?>> Active account</label>
            <?php if ($editing !== null): ?><a class="link-arrow" href="<?= e(url('/users')) ?>">Cancel edit</a><?php endif; ?>
            <button class="btn btn-accent btn-block" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save user</button>
        </form>
        <div class="note-panel inset">
            <h4>Role summary</h4>
            <p>Admins manage users, settings and the activity log. Staff handle medicines, inventory, purchases, customers, billing and reports.</p>
        </div>
    </aside>
</div>
