<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Administration</span><h2>Activity log</h2><p>A timeline of changes made across the workspace.</p></div>
</div>

<form class="toolbar panel" method="get" action="<?= e(url('/activity')) ?>">
    <div class="search-box"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search action or user"></div>
    <button class="btn btn-ghost" type="submit"><i data-lucide="filter" aria-hidden="true"></i> Apply</button>
</form>

<section class="panel" data-motion-reveal>
    <?php if ($logs === []): ?>
        <div class="empty-state"><i data-lucide="history" aria-hidden="true"></i><h3>No activity found</h3></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>When</th><th>User</th><th>Action</th><th>Record</th><th>Network address</th></tr></thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= e(format_date((string) $log['created_at'], 'd M Y, H:i')) ?></td>
                        <td><?= e($log['user_name'] ?? 'System') ?></td>
                        <td><span class="badge badge-accent"><?= e($log['action']) ?></span></td>
                        <td><?= e($log['entity_type'] !== '' ? $log['entity_type'] . ' ' . (string) $log['entity_id'] : '-') ?></td>
                        <td><?= e((string) $log['ip_address']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?= \App\Core\View::partial('partials.pagination', ['pagination' => $pagination]) ?>
</section>
