<?php
$socialLinks = social_links();
$footerVideo = site_setting('hero_video');
$footerPoster = image_url(site_setting('hero_image', default_hero_image()), default_hero_image());
?>
    </main>
    <footer class="site-footer">
        <?php if ($footerVideo !== ''): ?>
            <div class="footer-video-wrap" aria-hidden="true">
                <video class="footer-background-video" autoplay muted loop playsinline poster="<?= e($footerPoster); ?>">
                    <source src="<?= e(media_url($footerVideo)); ?>" type="<?= e(media_mime_type($footerVideo)); ?>">
                </video>
            </div>
        <?php endif; ?>
        <div class="footer-video-overlay"></div>
        <div class="footer-scenic-top"></div>
        <div class="container footer-grid footer-grid-scenic">
            <div class="footer-brand-block">
                <h3>Mzizima Tours & Events</h3>
                <p>Tour guiding, event planning, and curated experiences across Tanzania and Zanzibar built with local expertise and polished execution.</p>
                <?php if ($socialLinks): ?>
                    <div class="footer-socials">
                        <?php foreach ($socialLinks as $link): ?>
                            <a class="footer-social-link social-<?= e($link['slug']); ?>" href="<?= e($link['url']); ?>" target="_blank" rel="noopener" aria-label="<?= e($link['label']); ?>">
                                <span class="footer-social-icon"><?= social_icon_markup($link['slug']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="footer-link-column">
                <h4>Learn</h4>
                <p><a href="<?= BASE_URL; ?>index.php#about">About Mzizima</a></p>
                <p><a href="<?= BASE_URL; ?>index.php#gallery">Travel Stories</a></p>
                <p><a href="<?= BASE_URL; ?>index.php#our-services">Popular Tours</a></p>
                <p><a href="<?= BASE_URL; ?>index.php#team">Meet the Team</a></p>
            </div>
            <div class="footer-link-column">
                <h4>General</h4>
                <p><a href="<?= BASE_URL; ?>index.php#booking">Book a Tour</a></p>
                <p><a href="<?= BASE_URL; ?>index.php#destinations">Explore Destinations</a></p>
                <p><a href="<?= BASE_URL; ?>index.php#events">Upcoming Events</a></p>
                <p><a href="<?= BASE_URL; ?>index.php#portfolio">Portfolio</a></p>
            </div>
            <div class="footer-link-column">
                <h4>Resources</h4>
                <p><?= e(site_setting('contact_office', 'Dar es Salaam, Tanzania')); ?></p>
                <p><a href="tel:<?= e(site_setting('contact_phone', '+255 712 345 678')); ?>"><?= e(site_setting('contact_phone', '+255 712 345 678')); ?></a></p>
                <p><a href="mailto:<?= e(site_setting('contact_email', 'info@mzizimatours.com')); ?>"><?= e(site_setting('contact_email', 'info@mzizimatours.com')); ?></a></p>
                <p><a href="<?= BASE_URL; ?>admin/login.php">Admin Login</a></p>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y'); ?> Mzizima Tours & Events. Curated travel and event experiences across Tanzania and Zanzibar.</p>
            <p><a href="<?= BASE_URL; ?>index.php#home">Return to the top experience</a></p>
        </div>
    </footer>
    <script src="<?= BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
