<?php
/**
 * Global Topbar Header
 * Medical Store Management System
 */

$page_title = $page_title ?? 'Dashboard';
$current_user = current_user();
$flash_success = get_flash('success');
$flash_error = get_flash('error');
$flash_warning = get_flash('warning');
?>
<!-- Main Content Area Wrapper -->
<div class="main-wrapper">
    <!-- Topbar Navigation -->
    <header class="topbar">
        <div class="topbar-left">
            <button type="button" class="mobile-menu-toggle" aria-label="Toggle Navigation">
                <i data-lucide="menu"></i>
            </button>
            <h1 class="page-header-title"><?= htmlspecialchars($page_title) ?></h1>
        </div>

        <div class="topbar-right">
            <div class="topbar-date-pill">
                <i data-lucide="calendar"></i>
                <span><?= date('D, d M Y') ?></span>
            </div>

            <div class="user-mini-profile" style="background-color: var(--bg-subtle); padding: 4px 10px; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div class="user-avatar" style="width: 28px; height: 28px; font-size: 12px;">
                    <?= strtoupper(substr($current_user['username'], 0, 1)) ?>
                </div>
                <div class="user-info">
                    <span class="user-name" style="font-size: 12px;"><?= htmlspecialchars($current_user['username']) ?></span>
                </div>
                <span class="badge badge-info" style="font-size: 10px; padding: 2px 6px;"><?= strtoupper(htmlspecialchars($current_user['role'])) ?></span>
            </div>
        </div>
    </header>

    <!-- Page Body Content Area -->
    <main class="page-content">
        <?php if ($flash_success): ?>
            <div class="alert alert-success">
                <div class="alert-content">
                    <i data-lucide="check-circle-2"></i>
                    <span><?= htmlspecialchars($flash_success) ?></span>
                </div>
                <button type="button" class="alert-close" aria-label="Close Alert">
                    <i data-lucide="x"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($flash_error): ?>
            <div class="alert alert-danger">
                <div class="alert-content">
                    <i data-lucide="alert-circle"></i>
                    <span><?= htmlspecialchars($flash_error) ?></span>
                </div>
                <button type="button" class="alert-close" aria-label="Close Alert">
                    <i data-lucide="x"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($flash_warning): ?>
            <div class="alert alert-warning">
                <div class="alert-content">
                    <i data-lucide="alert-triangle"></i>
                    <span><?= htmlspecialchars($flash_warning) ?></span>
                </div>
                <button type="button" class="alert-close" aria-label="Close Alert">
                    <i data-lucide="x"></i>
                </button>
            </div>
        <?php endif; ?>
