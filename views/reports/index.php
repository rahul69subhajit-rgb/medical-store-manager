<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Insights</span><h2>Reports</h2><p>Sales, profit, stock and expiry data you can export.</p></div>
    <a class="btn btn-accent" href="<?= e(url('/reports/export?' . http_build_query(['type' => $type, 'from' => $from, 'to' => $to]))) ?>">
        <i data-lucide="download" aria-hidden="true"></i> Export CSV
    </a>
</div>

<nav class="tab-bar" aria-label="Report type" data-motion-reveal>
    <?php foreach ($types as $option): ?>
        <a class="tab <?= $type === $option ? 'active' : '' ?>" href="<?= e(url('/reports?type=' . $option . ($from !== '' ? '&from=' . urlencode($from) : '') . ($to !== '' ? '&to=' . urlencode($to) : ''))) ?>">
            <?= e(ucfirst($option === 'profit' ? 'profit and margin' : $option)) ?>
        </a>
    <?php endforeach; ?>
</nav>

<form class="toolbar panel" method="get" action="<?= e(url('/reports')) ?>">
    <input type="hidden" name="type" value="<?= e($type) ?>">
    <input class="input" type="date" name="from" value="<?= e($from) ?>" aria-label="From date">
    <input class="input" type="date" name="to" value="<?= e($to) ?>" aria-label="To date">
    <button class="btn btn-ghost" type="submit"><i data-lucide="filter" aria-hidden="true"></i> Apply</button>
    <a class="btn btn-ghost" href="<?= e(url('/reports?type=' . $type)) ?>">Clear dates</a>
</form>

<div class="kpi-grid compact" data-motion-stagger>
    <?php foreach ($report['kpis'] as $kpi): ?>
        <article class="kpi card">
            <div><span class="kpi-label"><?= e($kpi['label']) ?></span><strong class="kpi-value"><?= e($kpi['value']) ?></strong></div>
        </article>
    <?php endforeach; ?>
</div>

<section class="panel" data-motion-reveal>
    <div class="panel-head"><h3><?= e($report['label']) ?></h3><span class="badge badge-neutral"><?= count($report['rows']) ?> rows</span></div>
    <?php if ($report['rows'] === []): ?>
        <div class="empty-state"><i data-lucide="chart-column" aria-hidden="true"></i><h3>Nothing to report</h3><p>Try a wider date range.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><?php foreach ($report['columns'] as $column): ?><th><?= e($column) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                <?php foreach ($report['rows'] as $row): ?>
                    <tr><?php foreach (array_values($row) as $value): ?><td><?= e(is_scalar($value) ? (string) $value : '') ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
