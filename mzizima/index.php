<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'home';
$pageTitle = 'Home | ' . site_name();
$isSinglePage = true;
$errors = [
    'booking' => [],
    'contact' => [],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $formType = normalize_text($_POST['form_type'] ?? '');

    if ($formType === 'booking') {
        $name = normalize_text($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = normalize_text($_POST['phone'] ?? '');
        $serviceType = normalize_text($_POST['service_type'] ?? '');
        $eventDate = normalize_text($_POST['event_date'] ?? '');
        $guests = filter_var($_POST['guests'] ?? 0, FILTER_VALIDATE_INT);
        $message = normalize_text($_POST['message'] ?? '');

        if ($name === '' || strlen($name) < 2) {
            $errors['booking'][] = 'Please enter your full name.';
        }

        if (!$email) {
            $errors['booking'][] = 'Please enter a valid email address.';
        }

        if (!preg_match('/^\+?[0-9\s-]{7,20}$/', $phone)) {
            $errors['booking'][] = 'Please enter a valid phone number.';
        }

        if ($serviceType === '') {
            $errors['booking'][] = 'Please select a service type.';
        }

        if ($eventDate === '' || strtotime($eventDate) < strtotime(date('Y-m-d'))) {
            $errors['booking'][] = 'Please choose today or a future date.';
        }

        if (!$guests || $guests < 1 || $guests > 10000) {
            $errors['booking'][] = 'Please enter a valid number of guests.';
        }

        if ($message !== '' && strlen($message) < 10) {
            $errors['booking'][] = 'Additional details should be at least 10 characters when provided.';
        }

        if (!$errors['booking']) {
            $statement = $pdo->prepare('INSERT INTO bookings (name, email, phone, service_type, event_date, guests, message, created_at) VALUES (:name, :email, :phone, :service_type, :event_date, :guests, :message, NOW())');
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'service_type' => $serviceType,
                'event_date' => $eventDate,
                'guests' => $guests,
                'message' => $message,
            ]);

            set_flash('success', 'Your booking request has been submitted successfully.');
            redirect(BASE_URL . 'index.php#booking');
        }
    }

    if ($formType === 'contact') {
        $name = normalize_text($_POST['contact_name'] ?? '');
        $email = filter_var($_POST['contact_email'] ?? '', FILTER_VALIDATE_EMAIL);
        $message = normalize_text($_POST['contact_message'] ?? '');

        if ($name === '' || strlen($name) < 2) {
            $errors['contact'][] = 'Please enter your full name.';
        }

        if (!$email) {
            $errors['contact'][] = 'Please enter a valid email address.';
        }

        if (strlen($message) < 10) {
            $errors['contact'][] = 'Please write a message of at least 10 characters.';
        }

        if (!$errors['contact']) {
            $statement = $pdo->prepare('INSERT INTO contact_messages (name, email, message, created_at) VALUES (:name, :email, :message, NOW())');
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'message' => $message,
            ]);

            set_flash('contact_success', 'Thanks for contacting us. We will reply soon.');
            redirect(BASE_URL . 'index.php#contact');
        }
    }
}

$galleryItems = array_slice(find_all('gallery', 'created_at DESC'), 0, 8);
$portfolioItems = array_slice(find_all('portfolio', 'event_date DESC'), 0, 6);
$galleryCategories = gallery_categories();
$packages = find_all('packages', 'id DESC');
$teamMembers = find_all('team_members', 'sort_order ASC, id ASC');
$policies = find_all('policies', 'sort_order ASC, id ASC');
$destinations = find_all('destinations', 'sort_order ASC, id ASC');
$ads = $pdo->query('SELECT * FROM ads WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 3')->fetchAll();
$notifications = $pdo->query('SELECT * FROM notifications WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 4')->fetchAll();
$eventWishes = $pdo->query('SELECT * FROM event_wishes WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 4')->fetchAll();
$today = date('Y-m-d');
$upcoming = $pdo->prepare('SELECT * FROM events WHERE event_date >= :today ORDER BY event_date ASC LIMIT 3');
$upcoming->execute(['today' => $today]);
$upcomingEvents = $upcoming->fetchAll();
$past = $pdo->prepare('SELECT * FROM events WHERE event_date < :today ORDER BY event_date DESC LIMIT 3');
$past->execute(['today' => $today]);
$pastEvents = $past->fetchAll();
$bookingSuccess = get_flash('success');
$contactSuccess = get_flash('contact_success');
$heroEyebrow = site_setting('hero_eyebrow', 'Curated travel and event experiences');
$heroTitle = site_setting('hero_title', 'Discover Tanzania beautifully. Host memorable events confidently.');
$heroDescription = site_setting('hero_description', 'Mzizima Tours & Events blends local insight, polished coordination, and warm hospitality to deliver unforgettable tours, destination experiences, celebrations, and corporate gatherings.');
$heroImage = site_setting('hero_image', default_hero_image());
$heroVideo = site_setting('hero_video');
$aboutTitle = site_setting('about_title', 'Built around people, places, and polished experiences');
$aboutDescription = site_setting('about_description', 'Mzizima Tours & Events is a dynamic hospitality and experience company serving clients who want both professional coordination and authentic local insight. We combine tourism expertise with event execution to help people explore, celebrate, and connect with confidence.');
$contactOffice = site_setting('contact_office', 'Kariakoo, Dar es Salaam, Tanzania');
$contactPhone = site_setting('contact_phone', '+255 712 345 678');
$contactEmail = site_setting('contact_email', 'info@mzizimatours.com');
$mapQuery = site_setting('map_query', 'Tanzania');
$destinationCategories = destination_categories();
$heroPanels = array_slice($destinations, 0, 3);
$tourCards = array_slice($packages ?: $destinations, 0, 4);
$gallerySpotlight = array_slice($galleryItems, 0, 5);

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero hero-cinematic" id="home">
    <div class="container">
        <div class="hero-stage" data-reveal>
            <div class="hero-stage-media">
                <?php if ($heroVideo !== ''): ?>
                    <video class="hero-background-video" autoplay muted loop playsinline poster="<?= e(image_url($heroImage, default_hero_image())); ?>">
                        <source src="<?= e(media_url($heroVideo)); ?>" type="<?= e(media_mime_type($heroVideo)); ?>">
                    </video>
                <?php else: ?>
                    <img src="<?= e(image_url($heroImage, default_hero_image())); ?>" alt="Mzizima Tours hero visual">
                <?php endif; ?>
            </div>
            <div class="hero-stage-overlay"></div>
            <div class="hero-stage-content">
                <div class="hero-stage-grid">
                    <div class="hero-copy hero-stage-copy">
                        <span class="eyebrow"><?= e($heroEyebrow); ?></span>
                        <h1><?= e($heroTitle); ?></h1>
                        <p><?= e($heroDescription); ?></p>
                        <div class="hero-actions">
                            <a class="btn btn-primary" href="#booking">Plan with us</a>
                            <a class="btn btn-secondary hero-ghost-btn" href="#our-services">View tours</a>
                        </div>
                    </div>
                    <div class="hero-stage-rail" aria-label="Experience steps">
                        <?php for ($step = 1; $step <= 5; $step++): ?>
                            <span class="<?= $step === 3 ? 'active' : ''; ?>"><?= str_pad((string) $step, 2, '0', STR_PAD_LEFT); ?></span>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="hero-stage-panels">
                    <?php foreach ($heroPanels as $index => $destination): ?>
                        <article class="hero-panel">
                            <span class="hero-panel-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h3><?= e($destination['title']); ?></h3>
                            <p><?= e($destination['summary']); ?></p>
                            <a href="https://www.google.com/maps?q=<?= urlencode((string) $destination['map_query']); ?>" target="_blank" rel="noopener">More detail</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($notifications): ?>
<section class="section compact-top" id="notifications">
    <div class="container">
        <div class="notice-strip" data-reveal>
            <?php foreach ($notifications as $notification): ?>
                <article class="notice-item">
                    <span class="badge"><?= e($notification['title']); ?></span>
                    <p><?= e($notification['message']); ?></p>
                    <?php if (!empty($notification['link_label']) && !empty($notification['link_url'])): ?>
                        <a class="text-link" href="<?= e($notification['link_url']); ?>"><?= e($notification['link_label']); ?></a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section compact-top" id="about">
    <div class="container split-section about-shell">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">About us</span>
            <h2><?= e($aboutTitle); ?></h2>
            <p><?= e($aboutDescription); ?></p>
        </div>
        <div class="info-stack" data-reveal>
            <article class="info-card">
                <span class="icon-badge">&#10022;</span>
                <div>
                    <h3>Hospitality first</h3>
                    <p class="muted">Warm communication, reliable updates, and a guest-first experience from inquiry to delivery.</p>
                </div>
            </article>
            <article class="info-card">
                <span class="icon-badge">&#9992;</span>
                <div>
                    <h3>Tour logistics handled</h3>
                    <p class="muted">We coordinate routes, timing, transfers, local guidance, and meaningful destination moments.</p>
                </div>
            </article>
            <article class="info-card">
                <span class="icon-badge">&#9733;</span>
                <div>
                    <h3>Event execution polished</h3>
                    <p class="muted">From concept to guest flow, we manage the details that make celebrations and events feel elevated.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<?php if ($ads): ?>
<section class="section" id="ads">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Featured Offers</span>
            <h2>Promotions and spotlight experiences you can run from admin</h2>
            <p>Use this section for seasonal offers, premium packages, event campaigns, and last-minute availability.</p>
        </div>
        <div class="ads-grid">
            <?php foreach ($ads as $ad): ?>
                <article class="ad-card" data-reveal>
                    <div class="ad-copy">
                        <span class="badge">Featured Ad</span>
                        <h3><?= e($ad['title']); ?></h3>
                        <p><?= e($ad['summary']); ?></p>
                        <?php if (!empty($ad['cta_label']) && !empty($ad['cta_url'])): ?>
                            <a class="btn btn-primary" href="<?= e($ad['cta_url']); ?>"><?= e($ad['cta_label']); ?></a>
                        <?php endif; ?>
                    </div>
                    <div class="ad-visual">
                        <img src="<?= e(image_url($ad['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($ad['title']); ?>" loading="lazy">
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-soft" id="services">
    <div class="container">
        <div class="section-intro center-intro" data-reveal>
            <span class="eyebrow">Services</span>
            <h2>Modern support for tours, destination hosting, and event planning</h2>
            <p>Designed for travelers, couples, companies, communities, and brands that want smooth coordination with a premium local touch.</p>
        </div>
        <div class="service-grid">
            <article class="service-card" data-reveal>
                <span class="service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M4 6.5 9 4l6 2.5 5-2.5v13.5l-5 2.5-6-2.5-5 2.5V6.5Z"></path>
                        <path d="M9 4v13.5"></path>
                        <path d="M15 6.5V20"></path>
                    </svg>
                </span>
                <h3>Guided Tours</h3>
                <p class="muted">City explorations, safari planning, island escapes, cultural walks, and customized Tanzania itineraries.</p>
            </article>
            <article class="service-card" data-reveal>
                <span class="service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M7 3v3"></path>
                        <path d="M17 3v3"></path>
                        <path d="M4 8h16"></path>
                        <path d="M5 5.5h14a1 1 0 0 1 1 1V19a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6.5a1 1 0 0 1 1-1Z"></path>
                        <path d="M12 12.5c.55-.85 1.95-.85 2.5 0 .5.78.22 1.74-.55 2.34L12 16.35l-1.95-1.51c-.77-.6-1.05-1.56-.55-2.34.55-.85 1.95-.85 2.5 0Z"></path>
                    </svg>
                </span>
                <h3>Event Planning</h3>
                <p class="muted">Weddings, private celebrations, social experiences, decor coordination, timelines, and guest flow.</p>
            </article>
            <article class="service-card" data-reveal>
                <span class="service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path>
                        <path d="M4 8h16v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8Z"></path>
                        <path d="M4 13h16"></path>
                        <path d="M10 13v2h4v-2"></path>
                    </svg>
                </span>
                <h3>Corporate & Retreat Hosting</h3>
                <p class="muted">Conferences, launches, executive retreats, beach dinners, team experiences, and branded hosting support.</p>
            </article>
        </div>
    </div>
</section>

<section class="section" id="destinations">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Potential Areas</span>
            <h2>Top Tanzania and Zanzibar destinations we can plan around</h2>
            <p>These are ideal regions for tours, retreats, weddings, beach escapes, conferences, and curated guest experiences. Every destination below is editable from the admin panel.</p>
        </div>
        <div class="destination-layout">
            <div class="destination-grid">
                <?php foreach ($destinations as $destination): ?>
                    <article class="destination-card" data-reveal>
                        <img src="<?= e(image_url($destination['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($destination['title']); ?>" loading="lazy">
                        <div class="content">
                            <span class="badge"><?= e($destinationCategories[$destination['category']] ?? $destination['category']); ?></span>
                            <h3><?= e($destination['title']); ?></h3>
                            <p class="muted"><?= e($destination['region']); ?></p>
                            <p><?= e($destination['summary']); ?></p>
                            <?php if (!empty($destination['highlights'])): ?>
                                <p class="muted">Highlights: <?= e($destination['highlights']); ?></p>
                            <?php endif; ?>
                            <a class="text-link" href="https://www.google.com/maps?q=<?= urlencode((string) $destination['map_query']); ?>" target="_blank" rel="noopener">Open map</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="map-panel card-surface" data-reveal>
                <div class="section-heading-inline">
                    <h3>Map focus</h3>
                    <span class="muted">Editable from admin content settings</span>
                </div>
                <div class="map-embed">
                    <iframe src="https://www.google.com/maps?q=<?= urlencode($mapQuery); ?>&z=6&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
                <div class="map-chip-row">
                    <?php foreach (array_slice($destinations, 0, 4) as $destination): ?>
                        <a class="map-chip" href="https://www.google.com/maps?q=<?= urlencode((string) $destination['map_query']); ?>" target="_blank" rel="noopener"><?= e($destination['title']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-dark tours-showcase" id="our-services">
    <div class="container">
        <div class="section-intro center-intro section-intro-dark" data-reveal>
            <span class="eyebrow">Popular Tours</span>
            <h2>Choose from destination-led escapes, safari moments, and premium hosted experiences</h2>
            <p>Inspired by the layout you shared, but still powered by the packages and destinations you manage from admin.</p>
        </div>
        <?php if ($tourCards): ?>
            <div class="tour-poster-grid">
                <?php foreach ($tourCards as $index => $tour): ?>
                    <?php
                    $tourTitle = $tour['title'] ?? 'Tour';
                    $tourImage = image_url($tour['image'] ?? null, default_portfolio_image());
                    $tourMeta = isset($tour['type']) ? (package_types()[$tour['type']] ?? $tour['type']) : ($destinationCategories[$tour['category']] ?? ($tour['category'] ?? 'Experience'));
                    $tourSummary = $tour['summary'] ?? '';
                    ?>
                    <article class="tour-poster-card" data-reveal>
                        <img src="<?= e($tourImage); ?>" alt="<?= e($tourTitle); ?>" loading="lazy">
                        <div class="tour-poster-overlay"></div>
                        <div class="tour-poster-copy">
                            <span class="tour-poster-count"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h3><?= e($tourTitle); ?></h3>
                            <p class="tour-poster-meta"><?= e($tourMeta); ?></p>
                            <p><?= e($tourSummary); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Add packages from the admin panel to display them here.</div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-dark discover-showcase" id="gallery">
    <div class="container">
        <div class="discover-grid">
            <div class="discover-copy" data-reveal>
                <span class="eyebrow">Discover</span>
                <h2>Discover Tanzania in a new way</h2>
                <a class="discover-watch" href="<?= $gallerySpotlight ? e(media_url($gallerySpotlight[0]['file_name'])) : '#'; ?>" <?= $gallerySpotlight ? 'data-lightbox data-type="' . e($gallerySpotlight[0]['media_type']) . '" data-title="' . e($gallerySpotlight[0]['title']) . '"' : ''; ?>>
                    <span class="discover-play">&#9654;</span>
                    <span>Watch the visual story</span>
                </a>
                <p><?= e($aboutDescription); ?></p>
                <p class="discover-quote">“We design routes, moments, and event atmospheres that feel cinematic, grounded, and deeply local.”</p>
            </div>
            <?php if ($gallerySpotlight): ?>
                <div class="discover-mosaic" data-gallery-grid>
                    <?php foreach ($gallerySpotlight as $item): ?>
                        <article class="discover-tile" data-category="<?= e($item['category'] ?? 'culture'); ?>" data-reveal>
                            <a href="<?= e(media_url($item['file_name'])); ?>" data-lightbox data-type="<?= e($item['media_type']); ?>" data-title="<?= e($item['title']); ?>">
                                <?php if ($item['media_type'] === 'video'): ?>
                                    <video class="media-preview" muted>
                                        <source src="<?= e(media_url($item['file_name'])); ?>" type="video/mp4">
                                    </video>
                                <?php else: ?>
                                    <img class="media-preview" src="<?= e(image_url($item['file_name'], default_portfolio_image())); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                                <?php endif; ?>
                                <span class="discover-tile-play">&#9654;</span>
                                <span class="discover-tile-label"><?= e($item['title']); ?></span>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">No gallery media has been uploaded yet.</div>
            <?php endif; ?>
        </div>
        <?php if ($galleryItems): ?>
            <div class="filter-row discover-filter-row" data-reveal>
                <button class="filter-chip active" type="button" data-gallery-filter="all">All</button>
                <?php foreach ($galleryCategories as $key => $label): ?>
                    <button class="filter-chip" type="button" data-gallery-filter="<?= e($key); ?>"><?= e($label); ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="events">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Events</span>
            <h2>Upcoming and past experiences</h2>
            <p>See what is coming next and the kind of event and destination work we have already delivered.</p>
        </div>
        <?php if ($upcomingEvents || $pastEvents): ?>
            <div class="events-grid modern-grid">
                <?php foreach ($upcomingEvents as $event): ?>
                    <article class="event-card lift-card" data-reveal>
                        <img src="<?= e(image_url($event['image'] ?? null, default_event_image())); ?>" alt="<?= e($event['title']); ?>" loading="lazy">
                        <div class="content">
                            <span class="badge"><?= e(format_event_date($event['event_date'])); ?></span>
                            <h3><?= e($event['title']); ?></h3>
                            <p class="muted"><?= e($event['location']); ?> | Upcoming</p>
                            <p><?= e($event['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php foreach ($pastEvents as $event): ?>
                    <article class="event-card lift-card" data-reveal>
                        <img src="<?= e(image_url($event['image'] ?? null, default_event_image())); ?>" alt="<?= e($event['title']); ?>" loading="lazy">
                        <div class="content">
                            <span class="badge"><?= e(format_event_date($event['event_date'])); ?></span>
                            <h3><?= e($event['title']); ?></h3>
                            <p class="muted"><?= e($event['location']); ?> | Past</p>
                            <p><?= e($event['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Add events from the admin panel to feature them here.</div>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="portfolio">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Portfolio</span>
            <h2>Work we are proud to showcase</h2>
            <p>Selected event, hospitality, and destination experiences delivered for clients, brands, and communities.</p>
        </div>
        <?php if ($portfolioItems): ?>
            <div class="portfolio-grid modern-grid">
                <?php foreach ($portfolioItems as $item): ?>
                    <article class="portfolio-card lift-card" data-reveal>
                        <img src="<?= e(image_url($item['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                        <div class="content">
                            <span class="badge"><?= e($item['category']); ?></span>
                            <h3><?= e($item['title']); ?></h3>
                            <p class="muted"><?= e(format_event_date($item['event_date'])); ?></p>
                            <p><?= e($item['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Portfolio projects will appear here once published.</div>
        <?php endif; ?>
    </div>
</section>

<?php if ($eventWishes): ?>
<section class="section section-soft" id="wishes">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Event Wishes</span>
            <h2>Warm messages for celebrations, travel groups, and special moments</h2>
            <p>Perfect for weddings, retreats, departures, anniversaries, and spotlight greetings managed by your admin team.</p>
        </div>
        <div class="wishes-grid">
            <?php foreach ($eventWishes as $wish): ?>
                <article class="wish-card" data-reveal>
                    <?php if (!empty($wish['image'])): ?>
                        <img class="wish-image" src="<?= e(image_url($wish['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($wish['name']); ?>" loading="lazy">
                    <?php endif; ?>
                    <?php if (!empty($wish['badge'])): ?>
                        <span class="badge"><?= e($wish['badge']); ?></span>
                    <?php endif; ?>
                    <h3><?= e($wish['name']); ?></h3>
                    <p class="muted"><?= e($wish['occasion']); ?></p>
                    <p><?= e($wish['message']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-soft" id="team">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Our Team</span>
            <h2>People who coordinate your experience from start to finish</h2>
            <p>Our team combines planning, hospitality, operations, and creative execution so every tour or event feels smooth and memorable.</p>
        </div>
        <?php if ($teamMembers): ?>
            <div class="grid-4 team-grid">
                <?php foreach ($teamMembers as $member): ?>
                    <article class="team-member-card team-showcase-card" data-reveal>
                        <img class="media-preview" src="<?= e(image_url($member['image'] ?? null, default_team_image((int) ($member['sort_order'] ?? 1)))); ?>" alt="<?= e($member['name']); ?>" loading="lazy">
                        <div class="team-card-overlay"></div>
                        <div class="team-card-chip">
                            <span>Role</span>
                            <strong><?= e($member['role']); ?></strong>
                        </div>
                        <div class="team-info-panel team-bio-panel">
                            <span class="team-panel-label">Mzizima</span>
                            <h4><?= e($member['name']); ?></h4>
                            <p><?= e($member['bio']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Add team members from the admin panel to display them here.</div>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="booking">
    <div class="container booking-grid">
        <div class="form-card booking-panel" data-reveal>
            <div class="section-heading-inline">
                <h2>Booking form</h2>
                <span class="muted">Tour guiding, events, retreats</span>
            </div>
            <?php if ($bookingSuccess): ?>
                <div class="alert success"><?= e($bookingSuccess); ?></div>
            <?php endif; ?>
            <?php if ($errors['booking']): ?>
                <div class="alert error"><?= e(implode(' ', $errors['booking'])); ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                <input type="hidden" name="form_type" value="booking">
                <div class="form-grid">
                    <label>
                        Full Name
                        <input type="text" name="name" required minlength="2" autocomplete="name" value="<?= e($_POST['name'] ?? ''); ?>">
                    </label>
                    <label>
                        Email Address
                        <input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? ''); ?>">
                    </label>
                    <label>
                        Phone Number
                        <input type="tel" name="phone" required pattern="^\+?[0-9\s-]{7,20}$" autocomplete="tel" value="<?= e($_POST['phone'] ?? ''); ?>">
                    </label>
                    <label>
                        Service Type
                        <select name="service_type" required>
                            <option value="">Select service</option>
                            <option value="Tour Guide" <?= (($_POST['service_type'] ?? '') === 'Tour Guide') ? 'selected' : ''; ?>>Tour Guide</option>
                            <option value="Event Planning" <?= (($_POST['service_type'] ?? '') === 'Event Planning') ? 'selected' : ''; ?>>Event Planning</option>
                            <option value="Corporate Experience" <?= (($_POST['service_type'] ?? '') === 'Corporate Experience') ? 'selected' : ''; ?>>Corporate Experience</option>
                        </select>
                    </label>
                    <label>
                        Preferred Date
                        <input type="date" name="event_date" required min="<?= e(date('Y-m-d')); ?>" value="<?= e($_POST['event_date'] ?? ''); ?>">
                    </label>
                    <label>
                        Number of Guests
                        <input type="number" min="1" max="10000" name="guests" required value="<?= e($_POST['guests'] ?? ''); ?>">
                    </label>
                </div>
                <label>
                    Additional Details
                    <textarea name="message" minlength="10" placeholder="Tell us more about your plans"><?= e($_POST['message'] ?? ''); ?></textarea>
                </label>
                <input type="submit" value="Submit Booking">
            </form>
        </div>
        <div class="booking-side" data-reveal>
            <div class="card process-card">
                <h2>How we plan your experience</h2>
                <div class="process-list">
                    <div><span class="step-no">1</span><div><h3>Understand your goal</h3><p class="muted">We shape the route, mood, guest flow, and budget around what you need.</p></div></div>
                    <div><span class="step-no">2</span><div><h3>Build the right plan</h3><p class="muted">We align venues, transport, activities, timelines, staffing, and suppliers.</p></div></div>
                    <div><span class="step-no">3</span><div><h3>Deliver with confidence</h3><p class="muted">On the day, we manage the moving parts so guests enjoy a smooth experience.</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft" id="policies">
    <div class="container">
        <div class="section-intro" data-reveal>
            <span class="eyebrow">Policies</span>
            <h2>Important notes for bookings, travel, and event coordination</h2>
            <p>These help keep expectations clear before tours, retreats, corporate experiences, and event production begin.</p>
        </div>
        <?php if ($policies): ?>
            <div class="policy-grid">
                <?php foreach ($policies as $policy): ?>
                    <article class="card policy-card" data-reveal>
                        <span class="policy-icon">&#10003;</span>
                        <h3><?= e($policy['title']); ?></h3>
                        <p class="muted"><?= e($policy['summary']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Add policies from the admin panel to display them here.</div>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="contact">
    <div class="container contact-grid">
        <div class="form-card" data-reveal>
            <h2>Send a message</h2>
            <?php if ($contactSuccess): ?>
                <div class="alert success"><?= e($contactSuccess); ?></div>
            <?php endif; ?>
            <?php if ($errors['contact']): ?>
                <div class="alert error"><?= e(implode(' ', $errors['contact'])); ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                <input type="hidden" name="form_type" value="contact">
                <label>
                    Full Name
                    <input type="text" name="contact_name" required minlength="2" autocomplete="name" value="<?= e($_POST['contact_name'] ?? ''); ?>">
                </label>
                <label>
                    Email Address
                    <input type="email" name="contact_email" required autocomplete="email" value="<?= e($_POST['contact_email'] ?? ''); ?>">
                </label>
                <label>
                    Message
                    <textarea name="contact_message" required minlength="10"><?= e($_POST['contact_message'] ?? ''); ?></textarea>
                </label>
                <input type="submit" value="Send Message">
            </form>
        </div>
        <div class="contact-panel card-surface" data-reveal>
            <div class="section-heading-inline">
                <h2>Visit or call</h2>
                <span class="muted">Managed from admin</span>
            </div>
            <div class="contact-points">
                <p><strong>Office:</strong> <?= e($contactOffice); ?></p>
                <p><strong>Phone:</strong> <?= e($contactPhone); ?></p>
                <p><strong>Email:</strong> <?= e($contactEmail); ?></p>
            </div>
            <div class="map-embed">
                <iframe src="https://www.google.com/maps?q=<?= urlencode($mapQuery); ?>&z=10&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
