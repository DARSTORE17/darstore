<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Team Manager';
$currentAdminPage = 'team';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$member = $editId ? find_one('team_members', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_member'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $name = normalize_text($_POST['name'] ?? '');
        $role = normalize_text($_POST['role'] ?? '');
        $bio = normalize_text($_POST['bio'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($name === '' || $role === '' || $bio === '') {
            $errors[] = 'Please complete all required team fields.';
        }

        $existing = $id ? find_one('team_members', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Team image must be an image.';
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
                $statement = $pdo->prepare('UPDATE team_members SET name = :name, role = :role, bio = :bio, image = :image, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'name' => $name,
                    'role' => $role,
                    'bio' => $bio,
                    'image' => $imageName,
                    'sort_order' => $sortOrder,
                    'id' => $id,
                ]);
                set_flash('success', 'Team member updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO team_members (name, role, bio, image, sort_order, created_at) VALUES (:name, :role, :bio, :image, :sort_order, NOW())');
                $statement->execute([
                    'name' => $name,
                    'role' => $role,
                    'bio' => $bio,
                    'image' => $imageName,
                    'sort_order' => $sortOrder,
                ]);
                set_flash('success', 'Team member created successfully.');
            }
            redirect(BASE_URL . 'admin/team.php');
        }

        $member = compact('id', 'name', 'role', 'bio', 'sort_order');
        $member['image'] = $imageName;
        $action = 'create';
    }

    if (isset($_POST['delete_member'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('team_members', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM team_members WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Team member deleted.');
        }
        redirect(BASE_URL . 'admin/team.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM team_members WHERE name LIKE :term OR role LIKE :term ORDER BY sort_order ASC, id ASC');
    $statement->execute(['term' => '%' . $search . '%']);
    $members = $statement->fetchAll();
} else {
    $members = find_all('team_members', 'sort_order ASC, id ASC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $member ? 'Edit team member' : 'Add team member'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($member['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Full name
                    <input type="text" name="name" required value="<?= e($member['name'] ?? ''); ?>">
                </label>
                <label>
                    Role
                    <input type="text" name="role" required value="<?= e($member['role'] ?? ''); ?>">
                </label>
                <label>
                    Image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
                <label>
                    Image URL
                    <input type="url" name="image_url" value="<?= e(($member['image'] ?? '') && is_external_url($member['image'] ?? '') ? $member['image'] : ''); ?>" placeholder="https://example.com/photo.jpg or social media link">
                    <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="<?= e((string) ($member['sort_order'] ?? 0)); ?>">
                </label>
            </div>
            <label>
                Bio
                <textarea name="bio" required><?= e($member['bio'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_member">Save Team Member</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/team.php?action=create">Add Team Member</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search team
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search name or role">
            </label>
        </form>
        <?php if ($members): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($members as $row): ?>
                        <tr>
                            <td><?= e($row['name']); ?></td>
                            <td><?= e($row['role']); ?></td>
                            <td><?= e((string) $row['sort_order']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/team.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this team member?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_member">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No team members found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
