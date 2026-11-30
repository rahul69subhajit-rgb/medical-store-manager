<?php
/** @var string $content */
/** @var string $pageTitle */
/** @var array<string, mixed> $settings */
$motionOn = isset($_SESSION['animations_enabled']) ? (bool) $_SESSION['animations_enabled'] : true;
$flashMessages = \App\Core\Flash::pull();
?>
<!doctype html>
<html lang="en" data-motion="<?= $motionOn ? 'on' : 'off' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#081530">
    <title><?= e($pageTitle) ?> | MediStock</title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/public.css')) ?>">
</head>
<body class="public-body">
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header">
    <a class="brand" href="<?= e(url('/')) ?>">
        <span class="brand-mark decor-rings" aria-hidden="true"><i data-lucide="cross"></i></span>
        <span class="brand-text"><strong>MediStock</strong><small>Pharmacy manager</small></span>
    </a>
    <nav class="pill-nav" aria-label="Site navigation">
        <a href="<?= e(url('/')) ?>">Home</a>
        <a href="<?= e(url('/')) ?>#features">Features</a>
        <a href="<?= e(url('/terms')) ?>">Terms</a>
        <a href="<?= e(url('/privacy')) ?>">Privacy</a>
    </nav>
    <a class="btn btn-accent btn-sm" href="<?= e(url('/login')) ?>">
        <i data-lucide="log-in" aria-hidden="true"></i> Sign in
    </a>
</header>
<main id="main">
    <?php if ($flashMessages !== []): ?>
        <div class="toast-stack" data-toast-stack>
            <?php foreach ($flashMessages as $message): ?>
                <div class="toast toast-<?= e($message['type']) ?>" data-toast role="status">
                    <i data-lucide="<?= $message['type'] === 'success' ? 'circle-check' : 'circle-alert' ?>" aria-hidden="true"></i>
                    <span><?= e($message['message']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?= $content ?>
</main>
<footer class="site-footer">
    <span><?= e((string) ($settings['store_name'] ?? 'MediStock Pharmacy')) ?></span>
    <nav aria-label="Footer navigation">
        <a href="<?= e(url('/terms')) ?>">Terms</a>
        <a href="<?= e(url('/privacy')) ?>">Privacy</a>
        <a href="<?= e(url('/login')) ?>">Staff sign in</a>
    </nav>
</footer>
<script src="<?= e(asset('assets/vendor/lucide.min.js')) ?>"></script>
<script src="<?= e(asset('assets/vendor/anime.min.js')) ?>"></script>
<script src="<?= e(asset('assets/js/motion.js')) ?>"></script>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
