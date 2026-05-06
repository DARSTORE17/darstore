<?php
require_once __DIR__ . '/functions.php';
require_admin();
$pageTitle = $pageTitle ?? 'Admin Dashboard';
$currentAdminPage = $currentAdminPage ?? '';
$flashSuccess = get_flash('success');
$flashError = get_flash('error');
$siteLogoUrl = site_logo_url();
$adminUsername = $_SESSION['admin_username'] ?? 'Admin';
$adminNavItems = [
    ['page' => 'dashboard', 'href' => BASE_URL . 'admin/dashboard.php', 'label' => 'Overview', 'icon' => 'grid'],
    ['page' => 'bookings', 'href' => BASE_URL . 'admin/bookings.php', 'label' => 'Bookings', 'icon' => 'clipboard'],
    ['page' => 'messages', 'href' => BASE_URL . 'admin/messages.php', 'label' => 'Messages', 'icon' => 'mail'],
    ['page' => 'destinations', 'href' => BASE_URL . 'admin/destinations.php', 'label' => 'Destinations', 'icon' => 'map'],
    ['page' => 'packages', 'href' => BASE_URL . 'admin/packages.php', 'label' => 'Packages', 'icon' => 'box'],
    ['page' => 'events', 'href' => BASE_URL . 'admin/events.php', 'label' => 'Events', 'icon' => 'calendar'],
    ['page' => 'gallery', 'href' => BASE_URL . 'admin/gallery.php', 'label' => 'Gallery', 'icon' => 'image'],
    ['page' => 'portfolio', 'href' => BASE_URL . 'admin/portfolio.php', 'label' => 'Portfolio', 'icon' => 'briefcase'],
    ['page' => 'content', 'href' => BASE_URL . 'admin/content.php', 'label' => 'Content', 'icon' => 'edit'],
    ['page' => 'team', 'href' => BASE_URL . 'admin/team.php', 'label' => 'Team', 'icon' => 'users'],
    ['page' => 'ads', 'href' => BASE_URL . 'admin/ads.php', 'label' => 'Ads', 'icon' => 'megaphone'],
    ['page' => 'notifications', 'href' => BASE_URL . 'admin/notifications.php', 'label' => 'Notifications', 'icon' => 'bell'],
    ['page' => 'wishes', 'href' => BASE_URL . 'admin/wishes.php', 'label' => 'Event Wishes', 'icon' => 'spark'],
    ['page' => 'policies', 'href' => BASE_URL . 'admin/policies.php', 'label' => 'Policies', 'icon' => 'shield'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?> | Admin</title>
    <script>
        (() => {
            try {
                const theme = localStorage.getItem('mzizima-theme');
                if (theme === 'light' || theme === 'dark') {
                    document.documentElement.dataset.theme = theme;
                }
            } catch (error) {
                document.documentElement.removeAttribute('data-theme');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL; ?>assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a class="brand brand-admin" href="<?= BASE_URL; ?>admin/dashboard.php">
                <span class="brand-mark<?= $siteLogoUrl !== '' ? ' brand-mark-image' : ''; ?>">
                    <?php if ($siteLogoUrl !== ''): ?>
                        <img src="<?= e($siteLogoUrl); ?>" alt="<?= e(site_name()); ?> logo">
                    <?php else: ?>
                        M
                    <?php endif; ?>
                </span>
                <span>
                    <strong>Mzizima</strong>
                    <small>Admin Panel</small>
                </span>
            </a>
            <nav class="admin-nav">
                <span class="admin-nav-kicker">Main Menu</span>
                <?php foreach ($adminNavItems as $item): ?>
                    <a href="<?= e($item['href']); ?>" class="<?= $currentAdminPage === $item['page'] ? 'active' : ''; ?>">
                        <span class="admin-nav-icon admin-icon-<?= e($item['icon']); ?>" aria-hidden="true"></span>
                        <span><?= e($item['label']); ?></span>
                    </a>
                <?php endforeach; ?>
                <span class="admin-nav-kicker admin-nav-kicker-bottom">Preference</span>
                <a href="<?= BASE_URL; ?>admin/logout.php">
                    <span class="admin-nav-icon admin-icon-logout" aria-hidden="true"></span>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>
        <div class="admin-content">
            <div class="admin-topbar">
                <div>
                    <h1>Good to see you, <?= e(ucfirst((string) $adminUsername)); ?>!</h1>
                    <p>Improve your sales management and keep Mzizima content fresh.</p>
                </div>
                <div class="admin-topbar-tools">
                    <form class="admin-search" method="get" action="<?= BASE_URL; ?>admin/bookings.php">
                        <span aria-hidden="true"></span>
                        <input type="search" name="q" placeholder="Search bookings...">
                    </form>
                <div class="theme-menu admin-theme-menu">
                    <button class="theme-toggle" type="button" aria-label="Choose theme" aria-expanded="false" data-theme-toggle>
                        <span class="theme-toggle-icon" data-theme-current-icon aria-hidden="true">☀</span>
                    </button>
                    <div class="theme-dropdown" role="menu" aria-label="Theme options">
                        <button type="button" role="menuitem" data-theme-option="light"><span aria-hidden="true">☀</span><span>Light theme</span></button>
                        <button type="button" role="menuitem" data-theme-option="dark"><span aria-hidden="true">☾</span><span>Dark theme</span></button>
                        <button type="button" role="menuitem" data-theme-option="system"><span aria-hidden="true">◐</span><span>Device default</span></button>
                    </div>
                </div>
                </div>
            </div>
            <?php if ($flashSuccess): ?>
                <div class="alert success"><?= e($flashSuccess); ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert error"><?= e($flashError); ?></div>
            <?php endif; ?>
