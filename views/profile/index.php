<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Account</span><h2>My profile</h2><p>Review your account, change your password and tune the interface.</p></div>
</div>

<div class="profile-grid" data-motion-reveal>
    <section class="panel profile-card">
        <div class="profile-banner decor-rings" aria-hidden="true"></div>
        <div class="profile-avatar"><?= e(strtoupper(substr((string) $profile['name'], 0, 1))) ?></div>
        <h3><?= e($profile['name']) ?></h3>
        <p><?= e($profile['email']) ?></p>
        <span class="badge badge-accent"><?= e(ucfirst($profile['role'])) ?></span>
        <dl class="summary-list">
            <div><dt>Account status</dt><dd><?= $profile['is_active'] ? 'Active' : 'Inactive' ?></dd></div>
            <div><dt>Last sign in</dt><dd><?= e(format_date($profile['last_login_at'] ?? null, 'd M Y, H:i')) ?></dd></div>
            <div><dt>Member since</dt><dd><?= e(format_date($profile['created_at'] ?? null)) ?></dd></div>
        </dl>
    </section>

    <div class="profile-forms">
        <section class="panel form-panel">
            <div class="panel-head"><h3>Change password</h3><i data-lucide="lock-keyhole" aria-hidden="true"></i></div>
            <form method="post" action="<?= e(url('/profile/password')) ?>" data-password-form>
                <?= csrf_field() ?>
                <div class="field"><label for="current_password">Current password</label><input class="input" id="current_password" name="current_password" type="password" required autocomplete="current-password"></div>
                <div class="form-grid">
                    <div class="field"><label for="password">New password</label><input class="input" id="password" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
                    <div class="field"><label for="password_confirm">Confirm new password</label><input class="input" id="password_confirm" name="password_confirm" type="password" required minlength="8" autocomplete="new-password"><span class="error-text">Passwords do not match.</span></div>
                </div>
                <button class="btn btn-accent" type="submit"><i data-lucide="save" aria-hidden="true"></i> Update password</button>
            </form>
        </section>

        <section class="panel form-panel">
            <div class="panel-head"><h3>Animations</h3><i data-lucide="sparkles" aria-hidden="true"></i></div>
            <form method="post" action="<?= e(url('/profile/animations')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="animations" value="<?= $animationsOn ? '0' : '1' ?>">
                <p class="panel-note">Essential feedback stays quick and clear. Decorative motion is turned off below, and the system reduced motion setting is always respected.</p>
                <button class="btn btn-ghost" type="submit" data-motion-submit>
                    <i data-lucide="<?= $animationsOn ? 'sparkles' : 'sparkles-off' ?>" aria-hidden="true"></i>
                    Animations are <?= $animationsOn ? 'on' : 'off' ?>. Switch <?= $animationsOn ? 'off' : 'on' ?>
                </button>
            </form>
        </section>
    </div>
</div>
