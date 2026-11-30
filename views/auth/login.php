<div class="auth-card" data-motion-entrance>
    <span class="kicker">Secure sign in</span>
    <h1>Welcome back</h1>
    <p class="auth-subtitle">Use your staff account to continue to the workspace.</p>

    <form method="post" action="<?= e(url('/login')) ?>" data-auth-form novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">Email address</label>
            <div class="input-icon">
                <i data-lucide="mail" aria-hidden="true"></i>
                <input class="input" id="email" name="email" type="email" autocomplete="username"
                       placeholder="you@medistock.com" value="<?= e(old('email')) ?>" required>
            </div>
            <span class="error-text">Enter a valid email address.</span>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <div class="input-icon">
                <i data-lucide="lock-keyhole" aria-hidden="true"></i>
                <input class="input" id="password" name="password" type="password"
                       autocomplete="current-password" placeholder="Your password" required minlength="6">
                <button class="input-action" type="button" data-password-toggle aria-label="Show password">
                    <i data-lucide="eye" aria-hidden="true"></i>
                </button>
            </div>
            <span class="error-text">Enter your password.</span>
        </div>
        <button class="btn btn-accent btn-block" type="submit">
            <i data-lucide="log-in" aria-hidden="true"></i> Sign in
        </button>
    </form>

    <div class="auth-demo">
        <i data-lucide="info" aria-hidden="true"></i>
        <span>Demo account: <strong>admin@medistock.com</strong> with <strong>admin@123</strong>. Change it after your first sign in.</span>
    </div>
    <p class="auth-legal">
        By signing in you agree to our <a href="<?= e(url('/terms')) ?>">terms</a>
        and <a href="<?= e(url('/privacy')) ?>">privacy policy</a>.
    </p>
</div>
