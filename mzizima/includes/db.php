<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('SESSION_DIR', APP_ROOT . '/storage/sessions/');

if (session_status() === PHP_SESSION_NONE) {
    if (!is_dir(SESSION_DIR)) {
        mkdir(SESSION_DIR, 0755, true);
    }

    if (is_writable(SESSION_DIR)) {
        session_save_path(SESSION_DIR);
    }

    session_start();
}

date_default_timezone_set('Africa/Dar_es_Salaam');

define('DB_HOST', 'localhost');
define('DB_NAME', 'mzizima_tours');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/devid/mzizima/') ? '/devid/mzizima/' : (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/mzizima/') ? '/mzizima/' : '/'));
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', BASE_URL . 'assets/uploads/');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $exception) {
    exit('Database connection failed. Please update your database settings in includes/db.php.');
}

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS site_settings (
        setting_key VARCHAR(100) PRIMARY KEY,
        setting_value TEXT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS destinations (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        region VARCHAR(150) NOT NULL,
        category VARCHAR(50) NOT NULL DEFAULT 'tour',
        summary TEXT NOT NULL,
        map_query VARCHAR(255) NOT NULL,
        highlights TEXT NULL,
        image VARCHAR(255) NULL,
        sort_order INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS ads (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        summary TEXT NOT NULL,
        cta_label VARCHAR(100) NULL,
        cta_url VARCHAR(255) NULL,
        image VARCHAR(255) NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        sort_order INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS notifications (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        message TEXT NOT NULL,
        link_label VARCHAR(100) NULL,
        link_url VARCHAR(255) NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        sort_order INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS event_wishes (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        occasion VARCHAR(150) NOT NULL,
        message TEXT NOT NULL,
        badge VARCHAR(100) NULL,
        image VARCHAR(255) NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        sort_order INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        email VARCHAR(190) NOT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$pdo->exec("ALTER TABLE event_wishes ADD COLUMN IF NOT EXISTS image VARCHAR(255) NULL AFTER badge");

$defaultSettings = [
    'site_logo' => '',
    'hero_eyebrow' => 'Curated travel and event experiences',
    'hero_title' => 'Discover Tanzania beautifully. Host memorable events confidently.',
    'hero_description' => 'Mzizima Tours & Events blends local insight, polished coordination, and warm hospitality to deliver unforgettable tours, destination experiences, celebrations, and corporate gatherings.',
    'hero_image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
    'hero_video' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Elephants%20Grazing%20in%20Ngorongoro.webm',
    'about_title' => 'Built around people, places, and polished experiences',
    'about_description' => 'Mzizima Tours & Events is a dynamic hospitality and experience company serving clients who want both professional coordination and authentic local insight. We combine tourism expertise with event execution to help people explore, celebrate, and connect with confidence.',
    'contact_office' => 'Kariakoo, Dar es Salaam, Tanzania',
    'contact_phone' => '+255 712 345 678',
    'contact_email' => 'info@mzizimatours.com',
    'whatsapp_number' => '255712345678',
    'whatsapp_message' => 'Hello Mzizima Tours & Events',
    'facebook_url' => '',
    'instagram_url' => '',
    'linkedin_url' => '',
    'tiktok_url' => '',
    'map_query' => 'Tanzania',
];

$settingStatement = $pdo->prepare('INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (:setting_key, :setting_value)');
foreach ($defaultSettings as $key => $value) {
    $settingStatement->execute([
        'setting_key' => $key,
        'setting_value' => $value,
    ]);
}

$destinationCount = (int) $pdo->query('SELECT COUNT(*) FROM destinations')->fetchColumn();
if ($destinationCount === 0) {
    $destinationStatement = $pdo->prepare(
        'INSERT INTO destinations (title, region, category, summary, map_query, highlights, image, sort_order, created_at)
         VALUES (:title, :region, :category, :summary, :map_query, :highlights, :image, :sort_order, NOW())'
    );

    $defaultDestinations = [
        [
            'title' => 'Stone Town & Zanzibar Beaches',
            'region' => 'Zanzibar',
            'category' => 'tour',
            'summary' => 'Perfect for honeymoon escapes, cultural walks, spice tours, and luxury island stays.',
            'map_query' => 'Stone Town Zanzibar',
            'highlights' => 'Stone Town tours, beach hotels, dhow sunset cruises, spice farms',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Darajani%20Market%20in%20Zanzibar.jpg',
            'sort_order' => 1,
        ],
        [
            'title' => 'Serengeti & Ngorongoro Safari Circuit',
            'region' => 'Northern Tanzania',
            'category' => 'tour',
            'summary' => 'Ideal for wildlife safaris, photography expeditions, and premium guided itineraries.',
            'map_query' => 'Serengeti National Park',
            'highlights' => 'Game drives, migration season, crater excursions, lodge coordination',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
            'sort_order' => 2,
        ],
        [
            'title' => 'Dar es Salaam Event & Coastal Hosting',
            'region' => 'Dar es Salaam',
            'category' => 'event',
            'summary' => 'Strong for conferences, launches, beach events, team retreats, and executive hosting.',
            'map_query' => 'Dar es Salaam Tanzania',
            'highlights' => 'Conference venues, waterfront dinners, airport access, city logistics',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg',
            'sort_order' => 3,
        ],
    ];

    foreach ($defaultDestinations as $destination) {
        $destinationStatement->execute($destination);
    }
}

$adsCount = (int) $pdo->query('SELECT COUNT(*) FROM ads')->fetchColumn();
if ($adsCount === 0) {
    $adStatement = $pdo->prepare(
        'INSERT INTO ads (title, summary, cta_label, cta_url, image, is_active, sort_order, created_at)
         VALUES (:title, :summary, :cta_label, :cta_url, :image, :is_active, :sort_order, NOW())'
    );

    $defaultAds = [
        [
            'title' => 'Serengeti Migration Special',
            'summary' => 'Book a premium safari window with guided game drives, curated lodge stays, and photography-friendly timing.',
            'cta_label' => 'Book Safari',
            'cta_url' => '#booking',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
            'is_active' => 1,
            'sort_order' => 1,
        ],
        [
            'title' => 'Luxury Wedding Season Offer',
            'summary' => 'Celebrate with elegant decor coordination, guest flow support, and seamless destination planning.',
            'cta_label' => 'Plan Event',
            'cta_url' => '#contact',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg',
            'is_active' => 1,
            'sort_order' => 2,
        ],
    ];

    foreach ($defaultAds as $ad) {
        $adStatement->execute($ad);
    }
}

$notificationCount = (int) $pdo->query('SELECT COUNT(*) FROM notifications')->fetchColumn();
if ($notificationCount === 0) {
    $notificationStatement = $pdo->prepare(
        'INSERT INTO notifications (title, message, link_label, link_url, is_active, sort_order, created_at)
         VALUES (:title, :message, :link_label, :link_url, :is_active, :sort_order, NOW())'
    );

    $defaultNotifications = [
        [
            'title' => 'Now Booking',
            'message' => 'June to September safari dates and year-end event weekends are open for reservations.',
            'link_label' => 'Reserve now',
            'link_url' => '#booking',
            'is_active' => 1,
            'sort_order' => 1,
        ],
        [
            'title' => 'Travel Update',
            'message' => 'Airport pickup, city hosting, and Zanzibar extensions can be added to most packages on request.',
            'link_label' => 'Ask our team',
            'link_url' => '#contact',
            'is_active' => 1,
            'sort_order' => 2,
        ],
    ];

    foreach ($defaultNotifications as $notification) {
        $notificationStatement->execute($notification);
    }
}

$wishCount = (int) $pdo->query('SELECT COUNT(*) FROM event_wishes')->fetchColumn();
if ($wishCount === 0) {
    $wishStatement = $pdo->prepare(
        'INSERT INTO event_wishes (name, occasion, message, badge, image, is_active, sort_order, created_at)
         VALUES (:name, :occasion, :message, :badge, :image, :is_active, :sort_order, NOW())'
    );

    $defaultWishes = [
        [
            'name' => 'Amina & Joseph',
            'occasion' => 'Wedding Celebration',
            'message' => 'Wishing you a joyful beginning, beautiful memories, and a celebration filled with love and elegance.',
            'badge' => 'Best Wishes',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg',
            'is_active' => 1,
            'sort_order' => 1,
        ],
        [
            'name' => 'Safari Explorers Group',
            'occasion' => 'Adventure Send-Off',
            'message' => 'Have an unforgettable journey across Tanzania with amazing wildlife moments and smooth travel all the way.',
            'badge' => 'Safe Travels',
            'image' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
            'is_active' => 1,
            'sort_order' => 2,
        ],
    ];

    foreach ($defaultWishes as $wish) {
        $wishStatement->execute($wish);
    }
}
