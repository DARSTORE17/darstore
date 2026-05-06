<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Dashboard';
$currentAdminPage = 'dashboard';
$stats = dashboard_stats();
$rangeOptions = [
    'day' => ['label' => 'Last 24 hour', 'sql' => 'INTERVAL 1 DAY'],
    'week' => ['label' => 'Last weeks', 'sql' => 'INTERVAL 7 DAY'],
    'month' => ['label' => 'Last month', 'sql' => 'INTERVAL 1 MONTH'],
    'year' => ['label' => 'Last year', 'sql' => 'INTERVAL 1 YEAR'],
];
$activeRange = array_key_exists($_GET['range'] ?? '', $rangeOptions) ? (string) $_GET['range'] : 'month';
$rangeSql = $rangeOptions[$activeRange]['sql'];

$rangeCounts = [];
foreach (['bookings', 'contact_messages'] as $rangeTable) {
    $rangeCounts[$rangeTable] = (int) $pdo->query("SELECT COUNT(*) FROM {$rangeTable} WHERE created_at >= DATE_SUB(NOW(), {$rangeSql})")->fetchColumn();
}

$unreadMessages = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
$recentBookings = $pdo->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 3')->fetchAll();
$recentMessages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 3')->fetchAll();
$topPackage = $pdo->query('SELECT * FROM packages ORDER BY id DESC LIMIT 1')->fetch();
$destinationMix = $pdo->query('SELECT category, COUNT(*) AS total FROM destinations GROUP BY category ORDER BY total DESC')->fetchAll();

$bookingTrend = [];
for ($dayOffset = 6; $dayOffset >= 0; $dayOffset--) {
    $dateKey = date('Y-m-d', strtotime("-{$dayOffset} days"));
    $bookingTrend[$dateKey] = [
        'label' => date('D', strtotime($dateKey)),
        'total' => 0,
    ];
}
$trendStatement = $pdo->query("SELECT DATE(created_at) AS booking_day, COUNT(*) AS total FROM bookings WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at)");
foreach ($trendStatement->fetchAll() as $row) {
    if (isset($bookingTrend[$row['booking_day']])) {
        $bookingTrend[$row['booking_day']]['total'] = (int) $row['total'];
    }
}
$maxTrend = max(array_merge([1], array_column($bookingTrend, 'total')));

$statCards = [
    ['key' => 'bookings', 'label' => 'Total Bookings', 'icon' => 'clipboard', 'trend' => number_format($rangeCounts['bookings']) . ' in selected range'],
    ['key' => 'contact_messages', 'label' => 'Messages', 'icon' => 'mail', 'trend' => number_format($unreadMessages) . ' unread'],
    ['key' => 'packages', 'label' => 'Total Packages', 'icon' => 'box', 'trend' => number_format((int) ($stats['packages'] ?? 0)) . ' live offers'],
    ['key' => 'destinations', 'label' => 'Destinations', 'icon' => 'map', 'trend' => number_format((int) ($stats['destinations'] ?? 0)) . ' mapped areas'],
    ['key' => 'gallery', 'label' => 'Gallery Items', 'icon' => 'image', 'trend' => 'Media library'],
    ['key' => 'events', 'label' => 'Events', 'icon' => 'calendar', 'trend' => 'Experiences'],
    ['key' => 'portfolio', 'label' => 'Portfolio Items', 'icon' => 'briefcase', 'trend' => 'Showcase work'],
    ['key' => 'ads', 'label' => 'Ads', 'icon' => 'megaphone', 'trend' => 'Promotions'],
    ['key' => 'notifications', 'label' => 'Notifications', 'icon' => 'bell', 'trend' => 'Live notices'],
];
$totalContent = array_sum(array_map('intval', $stats));
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-dashboard-shell">
    <div class="admin-dashboard-tabs" aria-label="Dashboard range">
        <?php foreach ($rangeOptions as $key => $range): ?>
            <a class="<?= $activeRange === $key ? 'active' : ''; ?>" href="<?= BASE_URL; ?>admin/dashboard.php?range=<?= e($key); ?>"><?= e($range['label']); ?></a>
        <?php endforeach; ?>
    </div>

    <div class="admin-stats admin-stats-modern">
        <?php foreach (array_slice($statCards, 0, 4) as $card): ?>
            <article class="stats-card">
                <span class="stats-icon-wrap"><span class="stats-icon admin-icon-<?= e($card['icon']); ?>" aria-hidden="true"></span></span>
                <div>
                    <span class="stats-label"><?= e($card['label']); ?></span>
                    <strong><?= e(number_format((int) ($stats[$card['key']] ?? 0))); ?></strong>
                    <small><?= e($card['trend']); ?></small>
                </div>
                <span class="stats-more" aria-hidden="true">...</span>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="admin-analytics-grid">
        <article class="admin-card admin-chart-card">
            <div class="admin-card-heading">
                <div>
                    <h3>Sales Overview</h3>
                    <span class="muted">Your sales statistic report</span>
                </div>
                <a href="<?= BASE_URL; ?>admin/bookings.php">View Details</a>
            </div>
            <div class="dashboard-bars" aria-hidden="true">
                <?php foreach ($bookingTrend as $day): ?>
                    <?php $height = $day['total'] > 0 ? max(16, (int) round(($day['total'] / $maxTrend) * 88)) : 8; ?>
                    <span title="<?= e((string) $day['total']); ?> bookings" style="--bar-height: <?= e((string) $height); ?>%;"><i></i><em><?= e($day['label']); ?></em></span>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="admin-card admin-map-card">
            <div class="admin-card-heading">
                <div>
                    <h3>Customer Growth</h3>
                    <span class="muted">Based on tour destinations</span>
                </div>
            </div>
            <div class="dashboard-map" aria-hidden="true">
                <span class="map-dot map-dot-one"></span>
                <span class="map-dot map-dot-two"></span>
                <span class="map-dot map-dot-three"></span>
                <span class="map-zoom">+</span>
                <span class="map-zoom map-zoom-out">-</span>
            </div>
            <div class="dashboard-legend">
                <?php foreach ($destinationMix ?: [['category' => 'destinations', 'total' => 0]] as $mix): ?>
                    <span><i class="legend-green"></i><?= e(ucfirst(str_replace('_', ' ', (string) $mix['category']))); ?>: <?= e((string) $mix['total']); ?></span>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="admin-card admin-actions-card">
            <div class="admin-card-heading">
                <div>
                    <h3>Quick actions</h3>
                    <span class="muted">Create or update important content</span>
                </div>
            </div>
            <div class="actions">
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/content.php">Manage Content</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/messages.php">View Messages</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/destinations.php?action=create">Add Destination</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/gallery.php">Manage Gallery</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/events.php?action=create">Add Event</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/portfolio.php?action=create">Add Portfolio</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/packages.php?action=create">Add Package</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/ads.php?action=create">Add Ad</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/notifications.php?action=create">Add Notification</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/wishes.php?action=create">Add Wish</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/team.php?action=create">Add Team Member</a>
                <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/policies.php?action=create">Add Policy</a>
            </div>
        </article>

        <article class="admin-card admin-recent-card">
            <div class="admin-card-heading">
                <div>
                    <h3>Recent Order</h3>
                    <span class="muted">Latest booking activity</span>
                </div>
                <a href="<?= BASE_URL; ?>admin/bookings.php">Filter</a>
            </div>
            <div class="admin-mini-list">
                <?php if ($recentBookings): ?>
                    <?php foreach ($recentBookings as $booking): ?>
                        <a href="<?= BASE_URL; ?>admin/bookings.php">
                            <b><?= e($booking['name']); ?><small><?= e($booking['service_type']); ?> | <?= e(format_event_date($booking['event_date'])); ?></small></b>
                            <strong><?= e((string) $booking['guests']); ?></strong>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span><b>No bookings yet<small>New booking requests will appear here.</small></b><strong>0</strong></span>
                <?php endif; ?>
            </div>
        </article>

        <article class="admin-card admin-product-card">
            <div class="admin-card-heading">
                <div>
                    <h3>Top Product</h3>
                    <span class="muted">Latest package in admin</span>
                </div>
            </div>
            <strong><?= e($topPackage['title'] ?? 'No package'); ?></strong>
            <p><?= e($topPackage ? (($topPackage['price'] ?? '') . ' | ' . ($topPackage['duration'] ?? '')) : 'Add packages to show active products here.'); ?></p>
        </article>

        <article class="admin-card admin-message-card">
            <div class="admin-card-heading">
                <div>
                    <h3>Latest Messages</h3>
                    <span class="muted"><?= e((string) $unreadMessages); ?> unread messages</span>
                </div>
                <a href="<?= BASE_URL; ?>admin/messages.php">Open Inbox</a>
            </div>
            <div class="admin-mini-list">
                <?php if ($recentMessages): ?>
                    <?php foreach ($recentMessages as $message): ?>
                        <a href="<?= BASE_URL; ?>admin/messages.php">
                            <b><?= e($message['name']); ?><small><?= e($message['email']); ?></small></b>
                            <strong><?= (int) $message['is_read'] === 0 ? 'New' : 'Read'; ?></strong>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span><b>No messages yet<small>Contact form messages will appear here.</small></b><strong>0</strong></span>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
