<section class="hero">
    <div class="decor decor-rings" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
    <div class="hero-copy" data-motion-entrance>
        <span class="eyebrow">Pharmacy operations, simplified</span>
        <h1>Every batch, every bill, in one calm workspace.</h1>
        <p>MediStock helps your team track stock, dispense safely and understand the business, without the noise of a legacy desktop app.</p>
        <div class="hero-actions">
            <a class="btn btn-accent" href="<?= e(url('/login')) ?>">
                <i data-lucide="log-in" aria-hidden="true"></i> Sign in to workspace
            </a>
            <a class="btn btn-ghost" href="#features">Explore features</a>
        </div>
    </div>
    <div class="hero-card" data-motion-entrance>
        <div class="hero-card-top">
            <span class="kicker">Today at a glance</span>
            <i data-lucide="activity" aria-hidden="true"></i>
        </div>
        <div class="hero-metric"><span>Dispensing accuracy</span><strong>99.2%</strong></div>
        <div class="hero-meter"><span style="width: 92%"></span></div>
        <div class="hero-mini-grid">
            <div><i data-lucide="pill" aria-hidden="true"></i><span>Batch aware</span></div>
            <div><i data-lucide="receipt" aria-hidden="true"></i><span>Fast billing</span></div>
            <div><i data-lucide="chart-column" aria-hidden="true"></i><span>Clear reports</span></div>
        </div>
    </div>
</section>

<section class="feature-section" id="features">
    <div class="section-head" data-motion-reveal>
        <span class="kicker">Built for the counter</span>
        <h2>Everything your pharmacy needs</h2>
        <p>From the first supplier delivery to the final invoice, each step stays connected.</p>
    </div>
    <div class="feature-grid">
        <?php
        $features = [
            ['pill', 'Medicine catalogue', 'Keep compositions, categories, pricing and reorder levels in one place.'],
            ['warehouse', 'Batch inventory', 'Track every batch by expiry and adjust stock with a full audit trail.'],
            ['shopping-cart', 'Guided billing', 'First expiry first out allocation protects patients and reduces waste.'],
            ['chart-column', 'Useful reports', 'Sales, profit, stock and expiry reports export cleanly to CSV.'],
            ['users', 'Roles and access', 'Admin and staff permissions keep sensitive settings where they belong.'],
            ['history', 'Activity log', 'See who changed what, with timestamps and context.'],
        ];
        foreach ($features as [$icon, $title, $body]): ?>
            <article class="feature-card card card-lift" data-motion-reveal>
                <span class="feature-icon"><i data-lucide="<?= e($icon) ?>" aria-hidden="true"></i></span>
                <h3><?= e($title) ?></h3>
                <p><?= e($body) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="cta-band" data-motion-reveal>
    <div>
        <span class="kicker">Ready when you are</span>
        <h2>Open your pharmacy workspace</h2>
        <p>Sign in with your staff account and pick up where you left off.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/login')) ?>">
        <i data-lucide="arrow-right" aria-hidden="true"></i> Go to sign in
    </a>
</section>
