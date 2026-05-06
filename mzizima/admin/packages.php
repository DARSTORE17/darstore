<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Packages Manager';
$currentAdminPage = 'packages';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$package = $editId ? find_one('packages', $editId) : null;
$search = search_term();
$types = package_types();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_package'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $type = normalize_text($_POST['type'] ?? '');
        $price = normalize_text($_POST['price'] ?? '');
        $duration = normalize_text($_POST['duration'] ?? '');
        $summary = normalize_text($_POST['summary'] ?? '');
        $description = normalize_text($_POST['description'] ?? '');
        $features = normalize_text($_POST['features'] ?? '');
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($title === '' || $type === '' || $price === '' || $duration === '' || $summary === '' || $description === '') {
            $errors[] = 'Please complete all required package fields.';
        }

        $existing = $id ? find_one('packages', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Package cover must be an image.';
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
            if ($id && $existing) {
                $statement = $pdo->prepare('UPDATE packages SET title = :title, type = :type, price = :price, duration = :duration, summary = :summary, description = :description, features = :features, image = :image WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'type' => $type,
                    'price' => $price,
                    'duration' => $duration,
                    'summary' => $summary,
                    'description' => $description,
                    'features' => $features,
                    'image' => $imageName,
                    'id' => $id,
                ]);
                set_flash('success', 'Package updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO packages (title, type, price, duration, summary, description, features, image, created_at) VALUES (:title, :type, :price, :duration, :summary, :description, :features, :image, NOW())');
                $statement->execute([
                    'title' => $title,
                    'type' => $type,
                    'price' => $price,
                    'duration' => $duration,
                    'summary' => $summary,
                    'description' => $description,
                    'features' => $features,
                    'image' => $imageName,
                ]);
                set_flash('success', 'Package created successfully.');
            }
            redirect(BASE_URL . 'admin/packages.php');
        }

        $package = compact('id', 'title', 'type', 'price', 'duration', 'summary', 'description', 'features');
        $package['image'] = $imageName;
        $action = 'create';
    }

    if (isset($_POST['delete_package'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('packages', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM packages WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Package deleted.');
        }
        redirect(BASE_URL . 'admin/packages.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM packages WHERE title LIKE :term OR type LIKE :term OR summary LIKE :term ORDER BY id DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $packages = $statement->fetchAll();
} else {
    $packages = find_all('packages', 'id DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $package ? 'Edit package' : 'Add package'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($package['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Package title
                    <input type="text" name="title" required value="<?= e($package['title'] ?? ''); ?>">
                </label>
                <label>
                    Package type
                    <select name="type" required>
                        <option value="">Select type</option>
                        <?php foreach ($types as $key => $label): ?>
                            <option value="<?= e($key); ?>" <?= (($package['type'] ?? '') === $key) ? 'selected' : ''; ?>><?= e($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Price label
                    <input type="text" name="price" required value="<?= e($package['price'] ?? ''); ?>" placeholder="From $450 or TZS 950,000">
                </label>
                <label>
                    Duration
                    <input type="text" name="duration" required value="<?= e($package['duration'] ?? ''); ?>" placeholder="3 Days / 2 Nights">
                </label>
                <label>
                    Image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
                <label>
                    Image URL
                    <input type="url" name="image_url" value="<?= e(($package['image'] ?? '') && is_external_url($package['image'] ?? '') ? $package['image'] : ''); ?>" placeholder="https://example.com/image.jpg or social media link">
                    <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
                </label>
            </div>
            <label>
                Short summary
                <input type="text" name="summary" required value="<?= e($package['summary'] ?? ''); ?>">
            </label>
            <label>
                Description
                <textarea name="description" required><?= e($package['description'] ?? ''); ?></textarea>
            </label>
            <label>
                Features
                <textarea name="features" placeholder="Airport pickup, guide, meals, venue styling"><?= e($package['features'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_package">Save Package</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/packages.php?action=create">Add Package</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search packages
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search title or type">
            </label>
        </form>
        <?php if ($packages): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($packages as $row): ?>
                        <tr>
                            <td><?= e($row['title']); ?></td>
                            <td><?= e($types[$row['type']] ?? $row['type']); ?></td>
                            <td><?= e($row['price']); ?></td>
                            <td><?= e($row['duration']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/packages.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this package?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_package">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No packages found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
