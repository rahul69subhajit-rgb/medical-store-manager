<?php
/** @var string $content */
/** @var string $pageTitle */
$flashMessages = \App\Core\Flash::pull();
?>
<!doctype html>
<html lang="en" data-motion="on">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <meta name="theme-color" content="#081530">
    <title><?= e($pageTitle) ?> | MediStock</title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/auth.css')) ?>">
</head>
<body class="auth-body" data-authenticated="0" data-page="login">
<a class="skip-link" href="#main">Skip to main content</a>
<div class="auth-shell">
    <section class="auth-showcase" aria-label="About MediStock">
        <div class="decor decor-rings" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </div>
        <a class="brand brand-light" href="<?= e(url('/')) ?>">
            <span class="brand-mark decor-rings" aria-hidden="true"><i data-lucide="cross"></i></span>
            <span class="brand-text"><strong>MediStock</strong><small>Pharmacy manager</small></span>
        </a>
        <div class="showcase-copy" data-motion-entrance>
            <span class="eyebrow">Care, organised</span>
            <h2>A clearer way to run your pharmacy.</h2>
            <p>Track every batch from supplier to counter, bill with first expiry first out, and keep your team in sync.</p>
            <ul class="showcase-list">
                <li><i data-lucide="shield-check" aria-hidden="true"></i> Batch level traceability</li>
                <li><i data-lucide="sparkles" aria-hidden="true"></i> Calm, focused interface</li>
                <li><i data-lucide="chart-column" aria-hidden="true"></i> Reports ready to export</li>
            </ul>
        </div>
        <p class="showcase-foot">Secure access for authorised pharmacy staff</p>
    </section>
    <section class="auth-panel" id="main">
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
    </section>
</div>
<script src="<?= e(asset('assets/vendor/lucide.min.js')) ?>"></script>
<script src="<?= e(asset('assets/vendor/anime.min.js')) ?>"></script>
<script src="<?= e(asset('assets/js/motion.js')) ?>"></script>
<script src="<?= e(asset('assets/js/auth.js')) ?>"></script>
</body>
</html>
