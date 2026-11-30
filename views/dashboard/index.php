<div class="page-head" data-motion-entrance>
    <div>
        <span class="kicker">Overview</span>
        <h2>Good to see you, <?= e((string) (current_user()['name'] ?? 'there')) ?></h2>
        <p>Here is what is happening at <?= e((string) ($settings['store_name'] ?? 'your store')) ?> today.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-accent" href="<?= e(url('/billing')) ?>"><i data-lucide="shopping-cart" aria-hidden="true"></i> New bill</a>
        <a class="btn btn-ghost" href="<?= e(url('/purchases/create')) ?>"><i data-lucide="package-plus" aria-hidden="true"></i> Add purchase</a>
    </div>
</div>

<div class="kpi-grid" data-motion-stagger>
    <?php
    $kpis = [
        ['Today sales', money($todaySales), 'indian-rupee', 'accent'],
        ['Today profit', money($todayProfit), 'trending-up', 'success'],
        ['Medicines', (string) ($counts['medicines'] ?? 0), 'pill', 'blue'],
        ['Customers', (string) ($counts['customers'] ?? 0), 'users', 'blue'],
        ['Suppliers', (string) ($counts['suppliers'] ?? 0), 'truck', 'blue'],
        ['Orders', (string) ($counts['orders'] ?? 0), 'receipt', 'blue'],
    ];
    foreach ($kpis as [$label, $value, $icon, $tone]): ?>
        <article class="kpi card card-lift">
            <span class="kpi-icon tone-<?= e($tone) ?>"><i data-lucide="<?= e($icon) ?>" aria-hidden="true"></i></span>
            <div>
                <span class="kpi-label"><?= e($label) ?></span>
                <strong class="kpi-value" data-count-text="<?= e($value) ?>"><?= e($value) ?></strong>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<div class="dashboard-grid" data-motion-reveal>
    <section class="panel">
        <div class="panel-head">
            <h3>Recent sales</h3>
            <a class="link-arrow" href="<?= e(url('/sales')) ?>">View all <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>
        <?php if ($recentSales === []): ?>
            <div class="empty-state"><i data-lucide="receipt" aria-hidden="true"></i><h3>No sales yet</h3><p>Create your first bill to see it here.</p></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentSales as $sale): ?>
                        <tr>
                            <td><a href="<?= e(url('/sales/' . $sale['id'])) ?>"><?= e($sale['invoice_number']) ?></a></td>
                            <td><?= e($sale['customer_name'] ?? 'Walk in') ?></td>
                            <td><?= e(format_date((string) $sale['sale_date'])) ?></td>
                            <td class="text-right"><?= e(money($sale['grand_total'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="dashboard-side">
        <section class="panel">
            <div class="panel-head"><h3>Low stock</h3><a class="link-arrow" href="<?= e(url('/inventory')) ?>">Inventory</a></div>
            <?php if ($lowStock === []): ?>
                <p class="panel-note">All medicines are above reorder level.</p>
            <?php else: ?>
                <ul class="alert-list">
                    <?php foreach ($lowStock as $row): ?>
                        <li>
                            <span class="alert-icon badge badge-warning"><i data-lucide="triangle-alert" aria-hidden="true"></i></span>
                            <span class="alert-copy"><strong><?= e($row['name']) ?></strong><small><?= (int) $row['stock'] ?> left, reorder at <?= (int) $row['reorder_level'] ?></small></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
        <section class="panel">
            <div class="panel-head"><h3>Expiry watch</h3><a class="link-arrow" href="<?= e(url('/reports?type=expiry')) ?>">Report</a></div>
            <?php if ($expiring === []): ?>
                <p class="panel-note">No batches expire in the next 30 days.</p>
            <?php else: ?>
                <ul class="alert-list">
                    <?php foreach ($expiring as $row): ?>
                        <li>
                            <span class="alert-icon badge <?= (int) $row['days_left'] < 0 ? 'badge-danger' : 'badge-warning' ?>"><i data-lucide="clock" aria-hidden="true"></i></span>
                            <span class="alert-copy"><strong><?= e($row['medicine_name']) ?></strong><small><?= e($row['batch_number']) ?>, <?= e(format_date((string) $row['expiry_date'])) ?></small></span>
                            <span class="badge <?= (int) $row['days_left'] < 0 ? 'badge-danger' : 'badge-warning' ?>"><?= (int) $row['days_left'] ?> d</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>
