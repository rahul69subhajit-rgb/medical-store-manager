<?php
/** @var string $content */
/** @var string $pageTitle */
/** @var string $active */
/** @var array<string, mixed>|null $user */
$user = $user ?? current_user();
$motionOn = (bool) ($user['animations_enabled'] ?? ($_SESSION['animations_enabled'] ?? true));
$active = $active ?? '';
$nav = [
    ['dashboard', 'Dashboard', 'layout-dashboard', '/dashboard', true],
    ['medicines', 'Medicines', 'pill', '/medicines', \App\Core\Auth::can('medicines.manage')],
    ['categories', 'Categories', 'layout-grid', '/categories', \App\Core\Auth::can('medicines.manage')],
    ['inventory', 'Inventory', 'warehouse', '/inventory', \App\Core\Auth::can('inventory.manage')],
    ['suppliers', 'Suppliers', 'truck', '/suppliers', \App\Core\Auth::can('suppliers.manage')],
    ['purchases', 'Purchases', 'package-plus', '/purchases', \App\Core\Auth::can('purchases.manage')],
    ['customers', 'Customers', 'users', '/customers', \App\Core\Auth::can('customers.manage')],
    ['billing', 'Billing', 'shopping-cart', '/billing', \App\Core\Auth::can('billing.use')],
    ['sales', 'Sales history', 'receipt', '/sales', \App\Core\Auth::can('sales.view')],
    ['reports', 'Reports', 'chart-column', '/reports', \App\Core\Auth::can('reports.view')],
    ['users', 'Users and roles', 'user-cog', '/users', \App\Core\Auth::can('users.manage')],
    ['settings', 'Settings', 'settings', '/settings', \App\Core\Auth::can('settings.manage')],
    ['activity', 'Activity log', 'history', '/activity', \App\Core\Auth::can('activity.view')],
];
$flashMessages = \App\Core\Flash::pull();
?>
<!doctype html>
<html lang="en" data-motion="<?= $motionOn ? 'on' : 'off' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <meta name="theme-color" content="#081530">
    <title><?= e($pageTitle) ?> | MediStock</title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="app-body" data-authenticated="1" data-page="<?= e($active) ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<div class="app-shell">
    <aside class="sidebar" id="sidebar" aria-label="Main navigation">
        <a class="brand" href="<?= e(url('/dashboard')) ?>">
            <span class="brand-mark decor-rings" aria-hidden="true"><i data-lucide="cross"></i></span>
            <span class="brand-text"><strong>MediStock</strong><small>Pharmacy manager</small></span>
        </a>
        <nav class="side-nav">
            <?php foreach ($nav as [$key, $label, $icon, $path, $allowed]): ?>
                <?php if (!$allowed) { continue; } ?>
                <a href="<?= e(url($path)) ?>" class="side-link <?= $active === $key ? 'active' : '' ?>">
                    <i data-lucide="<?= e($icon) ?>" aria-hidden="true"></i><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="side-foot">
            <a class="side-link" href="<?= e(url('/profile')) ?>">
                <i data-lucide="circle-user" aria-hidden="true"></i>
                <span><?= e((string) ($user['name'] ?? 'My profile')) ?></span>
            </a>
            <form method="post" action="<?= e(url('/logout')) ?>" data-confirm="Sign out of MediStock?">
                <?= csrf_field() ?>
                <button class="side-link side-logout" type="submit">
                    <i data-lucide="log-out" aria-hidden="true"></i><span>Sign out</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="app-column">
        <header class="topbar">
            <button class="icon-btn menu-btn" type="button" data-sidebar-toggle aria-label="Open navigation">
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
            <div class="topbar-title">
                <span class="kicker">MediStock workspace</span>
                <h1><?= e($pageTitle) ?></h1>
            </div>
            <div class="topbar-actions">
                <form method="post" action="<?= e(url('/profile/animations')) ?>" class="motion-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="animations" value="<?= $motionOn ? '0' : '1' ?>">
                    <button class="motion-toggle" type="submit" data-motion-submit
                            aria-label="<?= $motionOn ? 'Turn animations off' : 'Turn animations on' ?>">
                        <i data-lucide="<?= $motionOn ? 'sparkles' : 'sparkles-off' ?>" aria-hidden="true"></i>
                        <span>Animations</span>
                        <span class="switch <?= $motionOn ? 'on' : '' ?>" aria-hidden="true"></span>
                    </button>
                </form>
                <a class="avatar" href="<?= e(url('/profile')) ?>" aria-label="Open profile">
                    <?= e(strtoupper(substr((string) ($user['name'] ?? 'U'), 0, 1))) ?>
                </a>
            </div>
        </header>

        <main class="content" id="main">
            <?php if ($flashMessages !== []): ?>
                <div class="toast-stack" data-toast-stack>
                    <?php foreach ($flashMessages as $message): ?>
                        <div class="toast toast-<?= e($message['type']) ?>" data-toast role="status">
                            <i data-lucide="<?= $message['type'] === 'success' ? 'circle-check' : ($message['type'] === 'error' ? 'circle-alert' : 'info') ?>" aria-hidden="true"></i>
                            <span><?= e($message['message']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?= $content ?>
        </main>
        <footer class="app-footer">
            <span>MediStock Pharmacy Manager</span>
            <span>Built for safer, faster dispensing</span>
        </footer>
    </div>
</div>
<div class="sidebar-scrim" data-sidebar-scrim hidden></div>
<script src="<?= e(asset('assets/vendor/lucide.min.js')) ?>"></script>
<script src="<?= e(asset('assets/vendor/anime.min.js')) ?>"></script>
<script src="<?= e(asset('assets/js/motion.js')) ?>"></script>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
<?php if ($active === 'billing'): ?>
<script src="<?= e(asset('assets/js/billing.js')) ?>"></script>
<?php endif; ?>
<?php if ($active === 'purchases'): ?>
<script src="<?= e(asset('assets/js/purchase.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
