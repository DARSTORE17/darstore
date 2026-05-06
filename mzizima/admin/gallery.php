<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Gallery Manager';
$currentAdminPage = 'gallery';
$errors = [];
$search = search_term();
$categories = gallery_categories();
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$galleryItem = $editId ? find_one('gallery', $editId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_gallery'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $description = normalize_text($_POST['description'] ?? '');
        $category = normalize_text($_POST['category'] ?? '');
        $mediaUrl = normalize_text($_POST['media_url'] ?? '');
        $upload = null;
        $existing = $id ? find_one('gallery', $id) : null;
        $fileName = $existing['file_name'] ?? null;
        $mediaType = $existing['media_type'] ?? 'image';

        if ($title === '') {
            $errors[] = 'Title is required.';
        }
        if (!isset($categories[$category])) {
            $errors[] = 'Please choose a valid gallery category.';
        }

        if (!empty($_FILES['media']['name'])) {
            $upload = upload_media($_FILES['media'] ?? [], $errors);
            if ($upload) {
                if ($fileName) {
                    remove_uploaded_file($fileName);
                }
                $fileName = $upload['file_name'];
                $mediaType = $upload['media_type'];
            }
        } elseif ($mediaUrl !== '') {
            $upload = validate_media_url($mediaUrl, $errors, ['image', 'video']);
            if ($upload) {
                if ($fileName) {
                    remove_uploaded_file($fileName);
                }
                $fileName = $upload['file_name'];
                $mediaType = $upload['media_type'];
            }
        } elseif (!$existing) {
            $errors[] = 'Please upload a local file or provide a media URL.';
        }

        if (!$errors && $upload) {
            // handled above, keep $fileName/$mediaType
        }

        if (!$errors && $fileName) {
            if ($existing) {
                $statement = $pdo->prepare('UPDATE gallery SET title = :title, description = :description, file_name = :file_name, category = :category, media_type = :media_type WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'description' => $description,
                    'file_name' => $fileName,
                    'category' => $category,
                    'media_type' => $mediaType,
                    'id' => $id,
                ]);
                set_flash('success', 'Gallery item updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO gallery (title, description, file_name, category, media_type, created_at) VALUES (:title, :description, :file_name, :category, :media_type, NOW())');
                $statement->execute([
                    'title' => $title,
                    'description' => $description,
                    'file_name' => $fileName,
                    'category' => $category,
                    'media_type' => $mediaType,
                ]);
                set_flash('success', 'Gallery item uploaded successfully.');
            }
            redirect(BASE_URL . 'admin/gallery.php');
        }

        $galleryItem = [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'file_name' => $fileName,
            'media_type' => $mediaType,
        ];
        $action = 'create';
    }

    if (isset($_POST['delete_gallery'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $item = find_one('gallery', $id);
        if ($item) {
            remove_uploaded_file($item['file_name']);
            $statement = $pdo->prepare('DELETE FROM gallery WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Gallery item deleted.');
            redirect(BASE_URL . 'admin/gallery.php');
        }
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM gallery WHERE title LIKE :term OR description LIKE :term ORDER BY created_at DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $galleryItems = $statement->fetchAll();
} else {
    $galleryItems = find_all('gallery', 'created_at DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit' || !$galleryItems): ?>
    <div class="form-card">
        <h2><?= $galleryItem ? 'Edit gallery media' : 'Add gallery media'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($galleryItem['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Title
                    <input type="text" name="title" required value="<?= e($galleryItem['title'] ?? ''); ?>">
                </label>
                <label>
                    Category
                    <select name="category" required>
                        <option value="">Select category</option>
                        <?php foreach ($categories as $key => $label): ?>
                            <option value="<?= e($key); ?>" <?= (($galleryItem['category'] ?? '') === $key) ? 'selected' : ''; ?>><?= e($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Upload local file
                    <input type="file" name="media" accept=".jpg,.jpeg,.png,.mp4">
                </label>
                <label>
                    Image or Video URL
                    <input type="url" name="media_url" value="<?= e(($galleryItem['file_name'] ?? '') && is_external_url($galleryItem['file_name'] ?? '') ? $galleryItem['file_name'] : ''); ?>" placeholder="https://example.com/media.jpg or social media link">
                    <small class="muted">Supports direct image URLs (jpg, png, gif, webp, mp4, webm) or social media links (Facebook, Instagram, Pinterest, Twitter/X, TikTok, LinkedIn).</small>
                </label>
            </div>
            <?php if (!empty($galleryItem['file_name'])): ?>
                <p class="muted">Current media</p>
                <?php if (($galleryItem['media_type'] ?? 'image') === 'video'): ?>
                    <video class="media-preview" style="max-width:320px;border-radius:18px;" controls>
                        <source src="<?= e(media_url($galleryItem['file_name'])); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <img class="media-preview" style="max-width:320px;border-radius:18px;" src="<?= e(image_url($galleryItem['file_name'] ?? null, default_portfolio_image())); ?>" alt="<?= e($galleryItem['title'] ?? 'Gallery item'); ?>">
                <?php endif; ?>
            <?php endif; ?>
            <label>
                Description
                <textarea name="description"><?= e($galleryItem['description'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_gallery"><?= $galleryItem ? 'Update Media' : 'Upload Media'; ?></button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <form class="filters" method="get">
            <label>
                Search gallery
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search title or description">
            </label>
        </form>
        <?php if ($galleryItems): ?>
            <div class="media-grid">
                <?php foreach ($galleryItems as $item): ?>
                    <article class="media-card">
                        <?php if ($item['media_type'] === 'video'): ?>
                            <video class="media-preview" controls>
                                <source src="<?= e(media_url($item['file_name'])); ?>" type="video/mp4">
                            </video>
                        <?php else: ?>
                            <img class="media-preview" src="<?= e(image_url($item['file_name'] ?? null, default_portfolio_image())); ?>" alt="<?= e($item['title']); ?>">
                        <?php endif; ?>
                        <div class="content">
                            <span class="badge"><?= e($categories[$item['category']] ?? ucfirst(str_replace('_', ' ', $item['category']))); ?></span>
                            <h3><?= e($item['title']); ?></h3>
                            <p class="muted"><?= e($item['description']); ?></p>
                            <form method="post" onsubmit="return confirm('Delete this gallery item?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                <input type="hidden" name="id" value="<?= e((string) $item['id']); ?>">
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/gallery.php?action=edit&id=<?= e((string) $item['id']); ?>">Edit</a>
                                    <button class="btn-danger btn-small" type="submit" name="delete_gallery">Delete</button>
                                </div>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No gallery items found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
