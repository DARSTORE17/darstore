<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Event Wishes Manager';
$currentAdminPage = 'wishes';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$wish = $editId ? find_one('event_wishes', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_wish'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $name = normalize_text($_POST['name'] ?? '');
        $occasion = normalize_text($_POST['occasion'] ?? '');
        $message = normalize_text($_POST['message'] ?? '');
        $badge = normalize_text($_POST['badge'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($name === '' || $occasion === '' || $message === '') {
            $errors[] = 'Please provide the wish name, occasion, and message.';
        }

        $existing = $id ? find_one('event_wishes', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Wish image must be an image.';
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
            if ($id && $wish) {
                $statement = $pdo->prepare('UPDATE event_wishes SET name = :name, occasion = :occasion, message = :message, badge = :badge, image = :image, is_active = :is_active, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'name' => $name,
                    'occasion' => $occasion,
                    'message' => $message,
                    'badge' => $badge,
                    'image' => $imageName,
                    'is_active' => $isActive,
                    'sort_order' => $sortOrder,
                    'id' => $id,
                ]);
                set_flash('success', 'Wish updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO event_wishes (name, occasion, message, badge, image, is_active, sort_order, created_at) VALUES (:name, :occasion, :message, :badge, :image, :is_active, :sort_order, NOW())');
                $statement->execute([
                    'name' => $name,
                    'occasion' => $occasion,
                    'message' => $message,
                    'badge' => $badge,
                    'image' => $imageName,
                    'is_active' => $isActive,
                    'sort_order' => $sortOrder,
                ]);
                set_flash('success', 'Wish created successfully.');
            }
            redirect(BASE_URL . 'admin/wishes.php');
        }

        $wish = [
            'id' => $id,
            'name' => $name,
            'occasion' => $occasion,
            'message' => $message,
            'badge' => $badge,
            'image' => $imageName,
            'is_active' => $isActive,
            'sort_order' => $sortOrder,
        ];
        $action = 'create';
    }

    if (isset($_POST['delete_wish'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('event_wishes', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM event_wishes WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Wish deleted.');
        }
        redirect(BASE_URL . 'admin/wishes.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM event_wishes WHERE name LIKE :term OR occasion LIKE :term OR message LIKE :term ORDER BY sort_order ASC, id DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $wishes = $statement->fetchAll();
} else {
    $wishes = find_all('event_wishes', 'sort_order ASC, id DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $wish ? 'Edit wish' : 'Add event wish'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($wish['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Name
                    <input type="text" name="name" required value="<?= e($wish['name'] ?? ''); ?>" placeholder="Amina & Joseph">
                </label>
                <label>
                    Occasion
                    <input type="text" name="occasion" required value="<?= e($wish['occasion'] ?? ''); ?>" placeholder="Wedding Celebration">
                </label>
                <label>
                    Badge
                    <input type="text" name="badge" value="<?= e($wish['badge'] ?? ''); ?>" placeholder="Best Wishes">
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="<?= e((string) ($wish['sort_order'] ?? 0)); ?>">
                </label>
                <label>
                    Image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
                <label>
                    Image URL
                    <input type="url" name="image_url" value="<?= e(($wish['image'] ?? '') && is_external_url($wish['image'] ?? '') ? $wish['image'] : ''); ?>" placeholder="https://example.com/wish.jpg or social media link">
                    <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
                </label>
            </div>
            <?php if (!empty($wish['image'])): ?>
                <p class="muted">Current image</p>
                <img class="media-preview" style="max-width:280px;border-radius:18px;" src="<?= e(image_url($wish['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($wish['name'] ?? 'Wish image'); ?>">
            <?php endif; ?>
            <label>
                Message
                <textarea name="message" required><?= e($wish['message'] ?? ''); ?></textarea>
            </label>
            <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1" <?= !isset($wish['is_active']) || (int) $wish['is_active'] === 1 ? 'checked' : ''; ?>>
                <span>Show this wish on the website</span>
            </label>
            <button type="submit" name="save_wish">Save Wish</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/wishes.php?action=create">Add Event Wish</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search wishes
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search wish content">
            </label>
        </form>
        <?php if ($wishes): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Occasion</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($wishes as $row): ?>
                        <tr>
                            <td><?= e($row['name']); ?></td>
                            <td><?= e($row['occasion']); ?></td>
                            <td><?= (int) $row['is_active'] === 1 ? 'Active' : 'Hidden'; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/wishes.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this wish?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_wish">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No event wishes found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
