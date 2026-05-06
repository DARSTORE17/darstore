<?php
require_once __DIR__ . '/functions.php';
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? site_name();
$isSinglePage = $isSinglePage ?? false;
$whatsappNumber = preg_replace('/\D+/', '', site_setting('whatsapp_number', '255712345678'));
$whatsappMessage = urlencode(site_setting('whatsapp_message', 'Hello Mzizima Tours & Events'));
$socialLinks = social_links();
$siteLogoUrl = site_logo_url();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?></title>
    <meta name="description" content="Mzizima Tours & Events creates memorable tours, destination experiences, and event moments across Tanzania.">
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
<body>
    <div class="floating-contact-dock">
        <a class="float-action whatsapp" href="https://wa.me/<?= e($whatsappNumber); ?>?text=<?= $whatsappMessage; ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
            <span class="float-icon"><?= social_icon_markup('whatsapp'); ?></span>
            <span class="float-label">WhatsApp</span>
        </a>
        <?php foreach ($socialLinks as $link): ?>
            <a class="float-action social social-<?= e($link['slug']); ?>" href="<?= e($link['url']); ?>" target="_blank" rel="noopener" aria-label="<?= e($link['label']); ?>">
                <span class="float-icon"><?= social_icon_markup($link['slug']); ?></span>
                <span class="float-label"><?= e($link['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
    <button class="scroll-top-button" type="button" aria-label="Scroll to top" data-scroll-top>
        <span aria-hidden="true"></span>
    </button>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="<?= BASE_URL; ?>index.php">
                <span class="brand-mark<?= $siteLogoUrl !== '' ? ' brand-mark-image' : ''; ?>">
                    <?php if ($siteLogoUrl !== ''): ?>
                        <img src="<?= e($siteLogoUrl); ?>" alt="<?= e(site_name()); ?> logo">
                    <?php else: ?>
                        M
                    <?php endif; ?>
                </span>
                <span class="brand-copy">
                    <strong>Mzizima</strong>
                    <small>Tanzania Tours and Events</small>
                </span>
            </a>
            <div class="nav-shell">
                <button class="nav-toggle" type="button" aria-label="Toggle menu">Menu</button>
                <nav class="site-nav">
                    <?php if ($isSinglePage): ?>
                        <a href="#home" class="<?= $currentPage === 'home' ? 'active' : ''; ?>">Home</a>
                        <a href="#about">About</a>
                        <a href="#services">Services</a>
                        <a href="#destinations">Destinations</a>
                        <a href="#our-services">Packages</a>
                        <a href="#gallery">Gallery</a>
                        <a href="#events">Events</a>
                        <a href="#portfolio">Portfolio</a>
                        <a href="#team">Team</a>
                        <a href="#policies">Policies</a>
                        <a href="#contact">Contact</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL; ?>index.php#home" class="<?= $currentPage === 'home' ? 'active' : ''; ?>">Home</a>
                        <a href="<?= BASE_URL; ?>index.php#about">About</a>
                        <a href="<?= BASE_URL; ?>index.php#services">Services</a>
                        <a href="<?= BASE_URL; ?>index.php#destinations">Destinations</a>
                        <a href="<?= BASE_URL; ?>index.php#our-services">Packages</a>
                        <a href="<?= BASE_URL; ?>index.php#gallery">Gallery</a>
                        <a href="<?= BASE_URL; ?>index.php#events">Events</a>
                        <a href="<?= BASE_URL; ?>index.php#portfolio">Portfolio</a>
                        <a href="<?= BASE_URL; ?>index.php#team">Team</a>
                        <a href="<?= BASE_URL; ?>index.php#policies">Policies</a>
                        <a href="<?= BASE_URL; ?>index.php#contact">Contact</a>
                    <?php endif; ?>
                </nav>
                <div class="theme-menu">
                    <button class="theme-toggle" type="button" aria-label="Choose theme" aria-expanded="false" data-theme-toggle>
                        <span class="theme-toggle-icon" data-theme-current-icon aria-hidden="true">☀</span>
                    </button>
                    <div class="theme-dropdown" role="menu" aria-label="Theme options">
                        <button type="button" role="menuitem" data-theme-option="light">
                            <span aria-hidden="true">☀</span>
                            <span>Light theme</span>
                        </button>
                        <button type="button" role="menuitem" data-theme-option="dark">
                            <span aria-hidden="true">☾</span>
                            <span>Dark theme</span>
                        </button>
                        <button type="button" role="menuitem" data-theme-option="system">
                            <span aria-hidden="true">◐</span>
                            <span>Device default</span>
                        </button>
                    </div>
                </div>
                <a class="header-cta" href="<?= $isSinglePage ? '#booking' : BASE_URL . 'index.php#booking'; ?>">Book Now</a>
            </div>
        </div>
    </header>
    <main>
