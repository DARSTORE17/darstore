<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Portfolio Manager';
$currentAdminPage = 'portfolio';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$project = $editId ? find_one('portfolio', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_project'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $category = normalize_text($_POST['category'] ?? '');
        $eventDate = normalize_text($_POST['event_date'] ?? '');
        $description = normalize_text($_POST['description'] ?? '');
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($title === '' || $category === '' || $eventDate === '' || $description === '') {
            $errors[] = 'Please complete all portfolio fields.';
        }

        $existing = $id ? find_one('portfolio', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Portfolio cover must be an image.';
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
                $statement = $pdo->prepare('UPDATE portfolio SET title = :title, category = :category, event_date = :event_date, description = :description, image = :image WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'category' => $category,
                    'event_date' => $eventDate,
                    'description' => $description,
                    'image' => $imageName,
                    'id' => $id,
                ]);
                set_flash('success', 'Portfolio item updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO portfolio (title, category, event_date, description, image, created_at) VALUES (:title, :category, :event_date, :description, :image, NOW())');
                $statement->execute([
                    'title' => $title,
                    'category' => $category,
                    'event_date' => $eventDate,
                    'description' => $description,
                    'image' => $imageName,
                ]);
                set_flash('success', 'Portfolio item created successfully.');
            }
            redirect(BASE_URL . 'admin/portfolio.php');
        }

        $project = [
            'id' => $id,
            'title' => $title,
            'category' => $category,
            'event_date' => $eventDate,
            'description' => $description,
            'image' => $imageName,
        ];
        $action = 'create';
    }

    if (isset($_POST['delete_project'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('portfolio', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM portfolio WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Portfolio item deleted.');
        }
        redirect(BASE_URL . 'admin/portfolio.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM portfolio WHERE title LIKE :term OR category LIKE :term ORDER BY event_date DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $projects = $statement->fetchAll();
} else {
    $projects = find_all('portfolio', 'event_date DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $project ? 'Edit portfolio item' : 'Add portfolio item'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($project['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Project title
                    <input type="text" name="title" required value="<?= e($project['title'] ?? ''); ?>">
                </label>
                <label>
                    Category
                    <input type="text" name="category" required value="<?= e($project['category'] ?? ''); ?>">
                </label>
                <label>
                    Date
                    <input type="date" name="event_date" required value="<?= e($project['event_date'] ?? ''); ?>">
                </label>
                <label>
                    Cover image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
            </div>
            <label>
                Cover image URL
                <input type="url" name="image_url" value="<?= e(($project['image'] ?? '') && is_external_url($project['image'] ?? '') ? $project['image'] : ''); ?>" placeholder="https://example.com/project.jpg or social media link">
                <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
            </label>
            <?php if (!empty($project['image'])): ?>
                <p class="muted">Current image</p>
                <img class="media-preview" style="max-width:280px;border-radius:18px;" src="<?= e(image_url($project['image'] ?? null, default_portfolio_image())); ?>" alt="<?= e($project['title'] ?? 'Portfolio image'); ?>">
            <?php endif; ?>
            <label>
                Description
                <textarea name="description" required><?= e($project['description'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_project">Save Portfolio Item</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/portfolio.php?action=create">Add Portfolio Item</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search portfolio
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search title or category">
            </label>
        </form>
        <?php if ($projects): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($projects as $row): ?>
                        <tr>
                            <td><?= e($row['title']); ?></td>
                            <td><?= e($row['category']); ?></td>
                            <td><?= e(format_event_date($row['event_date'])); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/portfolio.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this portfolio item?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_project">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No portfolio items found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
