<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Ads Manager';
$currentAdminPage = 'ads';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$ad = $editId ? find_one('ads', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_ad'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $summary = normalize_text($_POST['summary'] ?? '');
        $ctaLabel = normalize_text($_POST['cta_label'] ?? '');
        $ctaUrl = normalize_text($_POST['cta_url'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($title === '' || $summary === '') {
            $errors[] = 'Please provide the ad title and summary.';
        }

        $existing = $id ? find_one('ads', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Ad image must be an image file.';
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
                if ($imageName && !is_external_url($imageName)) {
                    remove_uploaded_file($imageName);
                }
                $imageName = $upload['file_name'];
            }
        }

        if (!$errors) {
            if ($id && $existing) {
                $statement = $pdo->prepare('UPDATE ads SET title = :title, summary = :summary, cta_label = :cta_label, cta_url = :cta_url, image = :image, is_active = :is_active, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'summary' => $summary,
                    'cta_label' => $ctaLabel,
                    'cta_url' => $ctaUrl,
                    'image' => $imageName,
                    'is_active' => $isActive,
                    'sort_order' => $sortOrder,
                    'id' => $id,
                ]);
                set_flash('success', 'Ad updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO ads (title, summary, cta_label, cta_url, image, is_active, sort_order, created_at) VALUES (:title, :summary, :cta_label, :cta_url, :image, :is_active, :sort_order, NOW())');
                $statement->execute([
                    'title' => $title,
                    'summary' => $summary,
                    'cta_label' => $ctaLabel,
                    'cta_url' => $ctaUrl,
                    'image' => $imageName,
                    'is_active' => $isActive,
                    'sort_order' => $sortOrder,
                ]);
                set_flash('success', 'Ad created successfully.');
            }
            redirect(BASE_URL . 'admin/ads.php');
        }

        $ad = [
            'id' => $id,
            'title' => $title,
            'summary' => $summary,
            'cta_label' => $ctaLabel,
            'cta_url' => $ctaUrl,
            'image' => $imageName,
            'is_active' => $isActive,
            'sort_order' => $sortOrder,
        ];
        $action = 'create';
    }

    if (isset($_POST['delete_ad'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('ads', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM ads WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Ad deleted.');
        }
        redirect(BASE_URL . 'admin/ads.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM ads WHERE title LIKE :term OR summary LIKE :term ORDER BY sort_order ASC, id DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $ads = $statement->fetchAll();
} else {
    $ads = find_all('ads', 'sort_order ASC, id DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $ad ? 'Edit ad' : 'Add ad'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($ad['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Ad title
                    <input type="text" name="title" required value="<?= e($ad['title'] ?? ''); ?>">
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="<?= e((string) ($ad['sort_order'] ?? 0)); ?>">
                </label>
                <label>
                    CTA label
                    <input type="text" name="cta_label" value="<?= e($ad['cta_label'] ?? ''); ?>" placeholder="Book now">
                </label>
                <label>
                    CTA URL
                    <input type="text" name="cta_url" value="<?= e($ad['cta_url'] ?? ''); ?>" placeholder="#booking or https://...">
                </label>
                <label>
                    Image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
                <label>
                    Image URL
                    <input type="url" name="image_url" value="<?= e(($ad['image'] ?? '') && is_external_url($ad['image'] ?? '') ? $ad['image'] : ''); ?>" placeholder="https://example.com/promo.jpg or social media link">
                    <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
                </label>
            </div>
            <?php if (!empty($ad['image'])): ?>
                <p class="muted">Current image</p>
                <img class="media-preview" style="max-width:280px;border-radius:18px;" src="<?= e(image_url($ad['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($ad['title'] ?? 'Ad image'); ?>">
            <?php endif; ?>
            <label>
                Summary
                <textarea name="summary" required><?= e($ad['summary'] ?? ''); ?></textarea>
            </label>
            <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1" <?= !isset($ad['is_active']) || (int) $ad['is_active'] === 1 ? 'checked' : ''; ?>>
                <span>Show this ad on the website</span>
            </label>
            <button type="submit" name="save_ad">Save Ad</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/ads.php?action=create">Add New Ad</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search ads
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search ad content">
            </label>
        </form>
        <?php if ($ads): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($ads as $row): ?>
                        <tr>
                            <td><?= e($row['title']); ?></td>
                            <td><?= (int) $row['is_active'] === 1 ? 'Active' : 'Hidden'; ?></td>
                            <td><?= e((string) $row['sort_order']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/ads.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this ad?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_ad">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No ads found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
