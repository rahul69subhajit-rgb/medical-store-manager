<section class="error-page" data-motion-entrance>
    <span class="error-code">500</span>
    <h1>Something went wrong</h1>
    <p>We could not complete this request. Try again shortly, or contact your administrator if the problem continues.</p>
    <?php if (!empty($debug) && is_array($debug)): ?>
        <details class="debug-box">
            <summary>Technical details</summary>
            <code><?= e((string) ($debug['message'] ?? 'Unknown error')) ?></code>
            <?php if (!empty($debug['file'])): ?>
                <code><?= e((string) $debug['file']) ?></code>
            <?php endif; ?>
        </details>
    <?php endif; ?>
    <div class="error-actions">
        <a class="btn btn-accent" href="<?= e(url('/')) ?>"><i data-lucide="house" aria-hidden="true"></i> Go home</a>
        <button class="btn btn-ghost" type="button" onclick="location.reload()">Try again</button>
    </div>
</section>
