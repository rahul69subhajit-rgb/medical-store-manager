<section class="error-page" data-motion-entrance>
    <span class="error-code">404</span>
    <h1>That page is not on the shelf</h1>
    <p>The address you followed does not match any page in MediStock. It may have moved or never existed.</p>
    <div class="error-actions">
        <a class="btn btn-accent" href="<?= e(url('/')) ?>"><i data-lucide="house" aria-hidden="true"></i> Go home</a>
        <?php if (\App\Core\Auth::check()): ?>
            <a class="btn btn-ghost" href="<?= e(url('/dashboard')) ?>">Open dashboard</a>
        <?php else: ?>
            <a class="btn btn-ghost" href="<?= e(url('/login')) ?>">Sign in</a>
        <?php endif; ?>
    </div>
</section>
