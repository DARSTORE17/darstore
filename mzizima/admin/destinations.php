<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Destinations Manager';
$currentAdminPage = 'destinations';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$destination = $editId ? find_one('destinations', $editId) : null;
$search = search_term();
$categories = destination_categories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_destination'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $region = normalize_text($_POST['region'] ?? '');
        $category = normalize_text($_POST['category'] ?? '');
        $summary = normalize_text($_POST['summary'] ?? '');
        $mapQuery = normalize_text($_POST['map_query'] ?? '');
        $highlights = normalize_text($_POST['highlights'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($title === '' || $region === '' || $summary === '' || $mapQuery === '') {
            $errors[] = 'Please complete all required destination fields.';
        }

        if (!isset($categories[$category])) {
            $errors[] = 'Please choose a valid destination category.';
        }

        $existing = $id ? find_one('destinations', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Destination image must be an image.';
                remove_uploaded_file($upload['file_name']);
            } elseif ($upload) {
                if ($imageName) {
                    remove_uploaded_file($imageName);
                }
                $imageName = $upload['file_name'];
            }
        } elseif ($imageUrl !== '') {
            $upload = validate_media_url($imageUrl, $errors, ['image']);
            if ($upload) {
                if ($imageName) {
                    remove_uploaded_file($imageName);
                }
                $imageName = $upload['file_name'];
            }
        }

        if (!$errors) {
            if ($existing) {
                $statement = $pdo->prepare('UPDATE destinations SET title = :title, region = :region, category = :category, summary = :summary, map_query = :map_query, highlights = :highlights, image = :image, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'region' => $region,
                    'category' => $category,
                    'summary' => $summary,
                    'map_query' => $mapQuery,
                    'highlights' => $highlights,
                    'image' => $imageName,
                    'sort_order' => $sortOrder,
                    'id' => $id,
                ]);
                set_flash('success', 'Destination updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO destinations (title, region, category, summary, map_query, highlights, image, sort_order, created_at) VALUES (:title, :region, :category, :summary, :map_query, :highlights, :image, :sort_order, NOW())');
                $statement->execute([
                    'title' => $title,
                    'region' => $region,
                    'category' => $category,
                    'summary' => $summary,
                    'map_query' => $mapQuery,
                    'highlights' => $highlights,
                    'image' => $imageName,
                    'sort_order' => $sortOrder,
                ]);
                set_flash('success', 'Destination created successfully.');
            }
            redirect(BASE_URL . 'admin/destinations.php');
        }

        $destination = compact('id', 'title', 'region', 'category', 'summary', 'map_query', 'highlights', 'sort_order');
        $destination['image'] = $imageName;
        $action = 'create';
    }

    if (isset($_POST['delete_destination'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('destinations', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM destinations WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Destination deleted.');
        }
        redirect(BASE_URL . 'admin/destinations.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM destinations WHERE title LIKE :term OR region LIKE :term OR summary LIKE :term ORDER BY sort_order ASC, id ASC');
    $statement->execute(['term' => '%' . $search . '%']);
    $destinations = $statement->fetchAll();
} else {
    $destinations = find_all('destinations', 'sort_order ASC, id ASC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $destination ? 'Edit destination' : 'Add destination'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($destination['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Destination title
                    <input type="text" name="title" required value="<?= e($destination['title'] ?? ''); ?>">
                </label>
                <label>
                    Region
                    <input type="text" name="region" required value="<?= e($destination['region'] ?? ''); ?>">
                </label>
                <label>
                    Category
                    <select name="category" required>
                        <option value="">Select category</option>
                        <?php foreach ($categories as $key => $label): ?>
                            <option value="<?= e($key); ?>" <?= (($destination['category'] ?? '') === $key) ? 'selected' : ''; ?>><?= e($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Map query
                    <input type="text" name="map_query" required value="<?= e($destination['map_query'] ?? ''); ?>" placeholder="Serengeti National Park">
                </label>
                <label>
                    Image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
                <label>
                    Image URL
                    <input type="url" name="image_url" value="<?= e(($destination['image'] ?? '') && is_external_url($destination['image'] ?? '') ? $destination['image'] : ''); ?>" placeholder="https://example.com/image.jpg or social media link">
                    <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="<?= e((string) ($destination['sort_order'] ?? 0)); ?>">
                </label>
            </div>
            <label>
                Summary
                <textarea name="summary" required><?= e($destination['summary'] ?? ''); ?></textarea>
            </label>
            <label>
                Highlights
                <textarea name="highlights" placeholder="Beach stays, safari routes, wedding venues, airport access"><?= e($destination['highlights'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_destination">Save Destination</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/destinations.php?action=create">Add Destination</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search destinations
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search title or region">
            </label>
        </form>
        <?php if ($destinations): ?>
            <div class="media-grid">
                <?php foreach ($destinations as $item): ?>
                    <article class="media-card">
                        <img class="media-preview" src="<?= e(image_url($item['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($item['title']); ?>">
                        <div class="content">
                            <span class="badge"><?= e($categories[$item['category']] ?? $item['category']); ?></span>
                            <h3><?= e($item['title']); ?></h3>
                            <p class="muted"><?= e($item['region']); ?></p>
                            <p><?= e($item['summary']); ?></p>
                            <?php if (!empty($item['highlights'])): ?>
                                <p class="muted">Highlights: <?= e($item['highlights']); ?></p>
                            <?php endif; ?>
                            <div class="table-actions">
                                <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/destinations.php?action=edit&id=<?= e((string) $item['id']); ?>">Edit</a>
                                <a class="btn btn-small btn-secondary" href="https://www.google.com/maps?q=<?= urlencode((string) $item['map_query']); ?>" target="_blank" rel="noopener">View Map</a>
                                <form method="post" onsubmit="return confirm('Delete this destination?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                    <input type="hidden" name="id" value="<?= e((string) $item['id']); ?>">
                                    <button class="btn-danger btn-small" type="submit" name="delete_destination">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No destinations found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
