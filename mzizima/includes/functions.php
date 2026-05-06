<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function site_name(): string
{
    return 'Mzizima Tours & Events';
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $message;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        redirect(BASE_URL . 'admin/login.php');
    }
}

function normalize_text(string $value): string
{
    return trim(filter_var($value, FILTER_UNSAFE_RAW));
}

function find_all(string $table, string $orderBy = 'id DESC'): array
{
    global $pdo;
    $allowedTables = ['gallery', 'events', 'portfolio', 'bookings', 'packages', 'team_members', 'policies', 'destinations', 'ads', 'notifications', 'event_wishes', 'contact_messages'];

    if (!in_array($table, $allowedTables, true)) {
        return [];
    }

    $statement = $pdo->query("SELECT * FROM {$table} ORDER BY {$orderBy}");
    return $statement->fetchAll();
}

function find_one(string $table, int $id): ?array
{
    global $pdo;
    $allowedTables = ['gallery', 'events', 'portfolio', 'bookings', 'admin', 'packages', 'team_members', 'policies', 'destinations', 'ads', 'notifications', 'event_wishes', 'contact_messages'];

    if (!in_array($table, $allowedTables, true)) {
        return null;
    }

    $statement = $pdo->prepare("SELECT * FROM {$table} WHERE id = :id LIMIT 1");
    $statement->execute(['id' => $id]);
    $row = $statement->fetch();

    return $row ?: null;
}

function upload_media(array $file, array &$errors): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors[] = 'Please choose a valid image or MP4 video.';
        return null;
    }

    $maxSize = 15 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxSize) {
        $errors[] = 'File size must be 15MB or less.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => ['extension' => 'jpg', 'type' => 'image'],
        'image/png' => ['extension' => 'png', 'type' => 'image'],
        'video/mp4' => ['extension' => 'mp4', 'type' => 'video'],
    ];

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG, and MP4 files are allowed.';
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime]['extension'];
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $errors[] = 'Upload failed. Please try again.';
        return null;
    }

    return [
        'file_name' => $filename,
        'media_type' => $allowed[$mime]['type'],
    ];
}

function is_external_url(?string $path): bool
{
    return is_string($path) && preg_match('/^https?:\/\//i', $path) === 1;
}

function normalize_media_path(string $path): string
{
    $path = trim(str_replace('\\', '/', $path));

    if ($path === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $path) === 1) {
        return $path;
    }

    if (defined('BASE_URL') && str_starts_with($path, BASE_URL)) {
        $path = substr($path, strlen(BASE_URL));
    }

    return ltrim($path, '/');
}

function curated_media_map(): array
{
    return [
        'hero-travel.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
        'event-placeholder.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
        'portfolio-placeholder.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Darajani%20Market%20in%20Zanzibar.jpg',
        'team-amina.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Portrait%20of%20woman.jpg',
        'team-kelvin.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Man%20classic%20portrait.jpg',
        'team-neema.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Woman%20photo.jpg',
        'team-hassan.svg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Man%20light%20portrait.jpg',
        'serengeti-safari.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg',
        'ngorongoro-crater.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20safari%20tour.jpg',
        'tarangire-park.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20%28Serengeti%20National%20Park%29%20Safari%20vehicle%20%2821113135729%29.jpg',
        'kilimanjaro-summit.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Mlima%20Kilimanjaro.jpg',
        'dar-beaches.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Pongwe%20Beach%20Zanzibar.jpg',
        'lake-tanganyika.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Beach%20at%20Zanzibar.jpg',
        'pemba-diving.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Nungwi-Beach-Zanzibar.jpg',
        'zanzibar-stone-town.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Darajani%20Market%20in%20Zanzibar.jpg',
        'spice-market.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Fruits%20market%20in%20Zanzibar.jpg',
        'maasai-village.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Kariakoo%20Market.jpg',
        'event-conference.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg',
        'wedding-decor.jpg' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg',
    ];
}

function curated_media_url(?string $path): ?string
{
    if (!$path) {
        return null;
    }

    $cleanPath = normalize_media_path($path);
    if ($cleanPath === '' || is_external_url($cleanPath)) {
        return null;
    }

    $map = curated_media_map();
    $baseName = basename($cleanPath);

    return $map[$baseName] ?? null;
}

function local_media_file(string $path): ?string
{
    $normalizedPath = normalize_media_path($path);
    if ($normalizedPath === '' || is_external_url($normalizedPath)) {
        return null;
    }

    $candidates = [];
    $baseName = basename($normalizedPath);

    if ($baseName !== '') {
        $candidates[] = UPLOAD_DIR . $baseName;
        $candidates[] = APP_ROOT . '/assets/images/' . $baseName;
    }

    if (str_starts_with($normalizedPath, 'assets/uploads/')) {
        $candidates[] = APP_ROOT . '/' . $normalizedPath;
    }

    if (str_starts_with($normalizedPath, 'assets/images/')) {
        $candidates[] = APP_ROOT . '/' . $normalizedPath;
    }

    foreach (array_unique($candidates) as $candidate) {
        if (is_file($candidate)) {
            return $candidate;
        }
    }

    return null;
}

function is_social_media_url(string $url): bool
{
    $socialDomains = [
        'facebook.com',
        'www.facebook.com',
        'fb.com',
        'www.fb.com',
        'instagram.com',
        'www.instagram.com',
        'pinterest.com',
        'www.pinterest.com',
        'pinterest.co.uk',
        'www.pinterest.co.uk',
        'twitter.com',
        'www.twitter.com',
        'x.com',
        'www.x.com',
        'tiktok.com',
        'www.tiktok.com',
        'linkedin.com',
        'www.linkedin.com',
    ];

    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    foreach ($socialDomains as $domain) {
        if ($host === $domain || str_ends_with($host, '.' . $domain)) {
            return true;
        }
    }
    return false;
}

function extract_social_image_url(string $url): ?string
{
    // For Pinterest - convert pin URL to image URL
    if (preg_match('/pinterest\.[a-z.]+\/pin\/(\d+)/i', $url, $matches)) {
        // Pinterest pin - we need to fetch the actual image
        // Return a special marker that we'll handle in image_url()
        return $url;
    }

    // For Facebook posts
    if (preg_match('/facebook\.com\/[^\/]+\/posts\/(\d+)/i', $url)) {
        return $url;
    }

    // For Instagram posts
    if (preg_match('/instagram\.com\/p\/([a-zA-Z0-9_]+)/i', $url)) {
        return $url;
    }

    // For Twitter/X posts
    if (preg_match('/(twitter|x)\.com\/[^\/]+\/status\/(\d+)/i', $url)) {
        return $url;
    }

    return $url;
}

function validate_media_url(string $url, array &$errors, array $allowedTypes = ['image']): ?array
{
    $url = trim($url);
    if ($url === '') {
        return null;
    }

    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please provide a valid media URL.';
        return null;
    }

    // Allow social media URLs (Facebook, Instagram, Pinterest, etc.)
    if (is_social_media_url($url)) {
        return [
            'file_name' => $url,
            'media_type' => 'image',
        ];
    }

    $path = strtolower((string) parse_url($url, PHP_URL_PATH));
    $extension = pathinfo($path, PATHINFO_EXTENSION);
    $map = [
        'jpg' => 'image',
        'jpeg' => 'image',
        'png' => 'image',
        'gif' => 'image',
        'webp' => 'image',
        'mp4' => 'video',
        'webm' => 'video',
    ];

    if (!isset($map[$extension]) || !in_array($map[$extension], $allowedTypes, true)) {
        $errors[] = 'Media URL must end with a valid image (jpg, jpeg, png, gif, webp) or video (mp4, webm) extension, or be a social media link (Facebook, Instagram, Pinterest, etc.).';
        return null;
    }

    return [
        'file_name' => $url,
        'media_type' => $map[$extension],
    ];
}

function remove_uploaded_file(?string $fileName): void
{
    if (!$fileName) {
        return;
    }

    if (is_external_url($fileName)) {
        return;
    }

    $path = UPLOAD_DIR . basename($fileName);
    if (is_file($path)) {
        unlink($path);
    }
}

function media_url(?string $path): string
{
    if (!$path) {
        return '';
    }

    $cleanPath = normalize_media_path($path);

    if (is_external_url($cleanPath)) {
        return $cleanPath;
    }

    $curatedUrl = curated_media_url($cleanPath);
    if ($curatedUrl !== null) {
        return $curatedUrl;
    }

    $filePath = local_media_file($cleanPath);
    if ($filePath === null) {
        return UPLOAD_URL . basename($cleanPath);
    }

    if (str_starts_with($filePath, UPLOAD_DIR)) {
        return UPLOAD_URL . basename($filePath);
    }

    $appRoot = str_replace('\\', '/', APP_ROOT);
    $relativePath = ltrim(str_replace($appRoot, '', str_replace('\\', '/', $filePath)), '/');

    return BASE_URL . $relativePath;
}

function get_social_image_url(string $socialUrl): string
{
    // For Pinterest pins - try to get the image
    if (preg_match('/pinterest\.[a-z.]+\/pin\/(\d+)/i', $socialUrl)) {
        // Use Pinterest's oEmbed or direct image extraction
        // Pinterest pin pages can be embedded via their widget
        return 'https://assets.pinterest.com/images/pidgets/pin_it_button.png';
    }

    // For Facebook posts
    if (preg_match('/facebook\.com\/[^\/]+\/posts\/(\d+)/i', $socialUrl)) {
        // Return a placeholder - Facebook images need API access
        return 'https://static.xx.fbcdn.net/rsrc.php/y1/r/a2Gp9L1B1x9.png';
    }

    // For Instagram posts
    if (preg_match('/instagram\.com\/p\/([a-zA-Z0-9_]+)/i', $socialUrl)) {
        // Return Instagram placeholder
        return 'https://static.cdninstagram.com/rsrc.php/v3/yR/r/S0U1ISldoqa.png';
    }

    // For Twitter/X posts
    if (preg_match('/(twitter|x)\.com\/[^\/]+\/status\/(\d+)/i', $socialUrl)) {
        // Return Twitter placeholder
        return 'https://abs.twimg.com/favicons/twitter.3.ico';
    }

    return '';
}

function image_url(?string $path, string $fallback): string
{
    if (!$path) {
        return media_url($fallback);
    }

    $cleanPath = normalize_media_path($path);

    // Handle social media URLs
    if (is_external_url($cleanPath) && is_social_media_url($cleanPath)) {
        $socialImage = get_social_image_url($cleanPath);
        if ($socialImage !== '') {
            return $socialImage;
        }
        // If no specific image found, return the social URL (might be an embed)
        return $cleanPath;
    }

    if (is_external_url($cleanPath)) {
        return $cleanPath;
    }

    $curatedUrl = curated_media_url($cleanPath);
    if ($curatedUrl !== null) {
        return $curatedUrl;
    }

    if (local_media_file($cleanPath) !== null) {
        return media_url($cleanPath);
    }

    return media_url($fallback);
}

/**
 * Get unique items from an array based on a specific field (e.g., image URL)
 * This helps prevent duplicate images from appearing
 *
 * @param array $items Array of items (e.g., gallery items, portfolio items)
 * @param string $field The field to check for uniqueness (default: 'file_name' for images)
 * @return array Array with unique items based on the specified field
 */
function get_unique_by_field(array $items, string $field = 'file_name'): array
{
    $seen = [];
    $unique = [];

    foreach ($items as $item) {
        $value = $item[$field] ?? '';
        if ($value === '' || !isset($seen[$value])) {
            $seen[$value] = true;
            $unique[] = $item;
        }
    }

    return $unique;
}

/**
 * Get unique items by their image URL base (ignoring query parameters and fragments)
 * This is useful for preventing duplicate images from different sources
 *
 * @param array $items Array of items with image/file_name field
 * @param string $imageField The field containing the image URL (default: 'file_name')
 * @return array Array with unique items based on image URL
 */
function get_unique_by_image(array $items, string $imageField = 'file_name'): array
{
    $seen = [];
    $unique = [];

    foreach ($items as $item) {
        $imageUrl = $item[$imageField] ?? '';
        if ($imageUrl === '') {
            $unique[] = $item;
            continue;
        }

        // Normalize the URL for comparison (remove query params, fragments)
        $normalizedUrl = normalize_image_identifier($imageUrl);

        if (!isset($seen[$normalizedUrl])) {
            $seen[$normalizedUrl] = true;
            $unique[] = $item;
        }
    }

    return $unique;
}

/**
 * Get a normalized identifier for an image URL for duplicate detection
 *
 * @param string $url The image URL
 * @return string Normalized identifier
 */
function normalize_image_identifier(string $url): string
{
    // For social media URLs, use the full URL as identifier
    if (is_social_media_url($url)) {
        return 'social:' . md5($url);
    }

    // Parse the URL
    $parsed = parse_url($url);
    $host = $parsed['host'] ?? '';
    $path = $parsed['path'] ?? '';

    // Get the filename from the path
    $filename = basename($path);

    // Create a normalized identifier based on host and filename
    return strtolower($host . '/' . $filename);
}

function image_or_empty_url(?string $path): string
{
    if (!$path) {
        return '';
    }

    $cleanPath = normalize_media_path($path);

    if (is_external_url($cleanPath)) {
        return $cleanPath;
    }

    $curatedUrl = curated_media_url($cleanPath);
    if ($curatedUrl !== null) {
        return $curatedUrl;
    }

    if (local_media_file($cleanPath) !== null) {
        return media_url($cleanPath);
    }

    return '';
}

function default_team_image(int $position = 1): string
{
    $images = [
        1 => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Portrait%20of%20woman.jpg',
        2 => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Man%20classic%20portrait.jpg',
        3 => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Woman%20photo.jpg',
        4 => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Man%20light%20portrait.jpg',
    ];

    return $images[$position] ?? $images[1];
}

function format_event_date(?string $date): string
{
    if (!$date) {
        return 'Date TBA';
    }

    return date('d M Y', strtotime($date));
}

function dashboard_stats(): array
{
    global $pdo;
    $tables = ['bookings', 'contact_messages', 'gallery', 'events', 'portfolio', 'packages', 'team_members', 'policies', 'destinations', 'ads', 'notifications', 'event_wishes'];
    $stats = [];

    foreach ($tables as $table) {
        $stats[$table] = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    }

    return $stats;
}

function search_term(): string
{
    return trim((string) ($_GET['q'] ?? ''));
}

function site_settings_map(): array
{
    global $pdo;
    static $settings;

    if (is_array($settings)) {
        return $settings;
    }

    $settings = [];
    $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
    }

    return $settings;
}

function site_setting(string $key, string $default = ''): string
{
    $settings = site_settings_map();
    return $settings[$key] ?? $default;
}

function default_hero_image(): string
{
    return 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg';
}

function site_logo_url(): string
{
    $configuredLogo = image_or_empty_url(site_setting('site_logo'));
    if ($configuredLogo !== '') {
        return $configuredLogo;
    }

    return image_or_empty_url('assets/images/logo.jpeg');
}

function media_mime_type(?string $path, string $default = 'video/mp4'): string
{
    $cleanPath = strtolower((string) normalize_media_path((string) $path));
    $extension = pathinfo($cleanPath, PATHINFO_EXTENSION);

    return match ($extension) {
        'webm' => 'video/webm',
        'ogg', 'ogv' => 'video/ogg',
        default => $default,
    };
}

function default_event_image(): string
{
    return 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg';
}

function default_portfolio_image(): string
{
    return 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Darajani%20Market%20in%20Zanzibar.jpg';
}

function social_platforms(): array
{
    return [
        'facebook_url' => ['label' => 'Facebook', 'slug' => 'facebook'],
        'instagram_url' => ['label' => 'Instagram', 'slug' => 'instagram'],
        'linkedin_url' => ['label' => 'LinkedIn', 'slug' => 'linkedin'],
        'tiktok_url' => ['label' => 'TikTok', 'slug' => 'tiktok'],
    ];
}

function social_links(): array
{
    $links = [];

    foreach (social_platforms() as $key => $platform) {
        $url = trim(site_setting($key));
        if ($url === '') {
            continue;
        }

        $links[] = [
            'key' => $key,
            'label' => $platform['label'],
            'slug' => $platform['slug'],
            'url' => $url,
        ];
    }

    return $links;
}

function social_icon_markup(string $slug): string
{
    $icons = [
        'whatsapp' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.05 4.94A9.9 9.9 0 0 0 12.02 2C6.5 2 2 6.48 2 12c0 1.76.46 3.48 1.32 5L2 22l5.14-1.29A10 10 0 1 0 19.05 4.94Zm-7.03 15.37a8.27 8.27 0 0 1-4.2-1.15l-.3-.18-3.05.77.81-2.97-.2-.31a8.3 8.3 0 1 1 6.94 3.84Zm4.56-6.2c-.25-.12-1.47-.72-1.7-.8-.23-.08-.4-.12-.56.12-.17.24-.64.8-.79.97-.15.17-.3.19-.56.06-.25-.12-1.08-.4-2.05-1.27-.76-.68-1.27-1.5-1.42-1.75-.15-.24-.02-.38.11-.5.12-.12.25-.3.38-.45.12-.14.17-.24.25-.4.08-.17.04-.31-.02-.44-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.24-.87.85-.87 2.08s.89 2.43 1.02 2.6c.12.17 1.74 2.66 4.22 3.72.59.26 1.06.41 1.42.53.6.19 1.15.16 1.59.1.49-.07 1.47-.6 1.68-1.19.21-.59.21-1.09.14-1.19-.06-.1-.22-.16-.47-.28Z"/></svg>',
        'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8.2h2.76l.41-3.2H13.5V8.56c0-.93.26-1.56 1.6-1.56h1.71V4.14c-.3-.04-1.31-.14-2.49-.14-2.47 0-4.16 1.5-4.16 4.27v2.33H7.38v3.2h2.78V22h3.34Z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5A3.95 3.95 0 0 0 7.75 20.2h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm8.95 1.35a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3ZM12 6.86A5.14 5.14 0 1 1 6.86 12 5.14 5.14 0 0 1 12 6.86Zm0 1.8A3.34 3.34 0 1 0 15.34 12 3.35 3.35 0 0 0 12 8.66Z"/></svg>',
        'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.5 8.5H2.56V22H5.5V8.5ZM4.03 2A1.97 1.97 0 1 0 4 5.94 1.97 1.97 0 0 0 4.03 2ZM22 13.52C22 9.45 19.83 7.56 16.94 7.56c-2.34 0-3.39 1.28-3.98 2.18V8.5H10.02c.04.82 0 13.5 0 13.5h2.94v-7.54c0-.4.03-.8.15-1.08.32-.8 1.04-1.63 2.25-1.63 1.58 0 2.2 1.2 2.2 2.96V22H22v-8.48Z"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.83 3c.2 1.69 1.16 3.22 2.69 4.08a6.1 6.1 0 0 0 3.17.82v2.95a8.94 8.94 0 0 1-3.7-.84v5.6c0 3.5-2.84 6.34-6.34 6.34A6.34 6.34 0 0 1 6 10.78a6.34 6.34 0 0 1 7.27-1.17v3.1a3.46 3.46 0 1 0 1.56 2.9V3h.01Z"/></svg>',
    ];

    return $icons[$slug] ?? '';
}

function save_site_settings(array $values): void
{
    global $pdo;

    $statement = $pdo->prepare(
        'INSERT INTO site_settings (setting_key, setting_value)
         VALUES (:setting_key, :setting_value)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );

    foreach ($values as $key => $value) {
        $statement->execute([
            'setting_key' => $key,
            'setting_value' => $value,
        ]);
    }
}

function gallery_categories(): array
{
    return [
        'beach' => 'Beach',
        'wildlife' => 'Wildlife',
        'culture' => 'Culture',
        'modern_luxury_life' => 'Modern Luxury Life',
    ];
}

function destination_categories(): array
{
    return [
        'tour' => 'Tour Destination',
        'event' => 'Event Destination',
        'retreat' => 'Retreat Destination',
        'luxury' => 'Luxury Destination',
    ];
}

function package_types(): array
{
    return [
        'tour' => 'Tour Package',
        'event' => 'Event Package',
        'adventure' => 'Adventure Package',
        'luxury' => 'Luxury Experience',
        'corporate' => 'Corporate Package',
    ];
}
