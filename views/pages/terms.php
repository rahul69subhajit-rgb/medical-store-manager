<article class="legal-page">
    <header class="legal-head" data-motion-entrance>
        <span class="kicker">Legal</span>
        <h1>Terms of service</h1>
        <p>Last updated 30 November 2026</p>
    </header>
    <div class="legal-body" data-motion-reveal>
        <section>
            <h2>1. Use of this application</h2>
            <p>MediStock is provided for authorised staff of <?= e((string) ($settings['store_name'] ?? 'MediStock Pharmacy')) ?>. Use it only for legitimate pharmacy operations and keep your account credentials private.</p>
        </section>
        <section>
            <h2>2. Accounts and access</h2>
            <p>Administrators create user accounts and assign roles. You are responsible for activity performed with your account. Change your password if you suspect unauthorised access and notify your administrator.</p>
        </section>
        <section>
            <h2>3. Stock and billing data</h2>
            <p>Stock levels, batch expiries and invoices are recorded for operational and audit purposes. Always verify medicines and quantities before dispensing. The application supports, but does not replace, professional judgement.</p>
        </section>
        <section>
            <h2>4. Availability</h2>
            <p>The service depends on the configured database and hosting environment. Maintenance or connectivity failures may temporarily interrupt access.</p>
        </section>
        <section>
            <h2>5. Changes to these terms</h2>
            <p>These terms may be updated as the application evolves. The current version is always available on this page.</p>
        </section>
    </div>
    <a class="link-arrow" href="<?= e(url('/')) ?>"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to home</a>
</article>
