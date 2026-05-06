<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Notifications Manager';
$currentAdminPage = 'notifications';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$notification = $editId ? find_one('notifications', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_notification'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $message = normalize_text($_POST['message'] ?? '');
        $linkLabel = normalize_text($_POST['link_label'] ?? '');
        $linkUrl = normalize_text($_POST['link_url'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($title === '' || $message === '') {
            $errors[] = 'Please provide the notification title and message.';
        }

        if (!$errors) {
            if ($id && $notification) {
                $statement = $pdo->prepare('UPDATE notifications SET title = :title, message = :message, link_label = :link_label, link_url = :link_url, is_active = :is_active, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'message' => $message,
                    'link_label' => $linkLabel,
                    'link_url' => $linkUrl,
                    'is_active' => $isActive,
                    'sort_order' => $sortOrder,
                    'id' => $id,
                ]);
                set_flash('success', 'Notification updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO notifications (title, message, link_label, link_url, is_active, sort_order, created_at) VALUES (:title, :message, :link_label, :link_url, :is_active, :sort_order, NOW())');
                $statement->execute([
                    'title' => $title,
                    'message' => $message,
                    'link_label' => $linkLabel,
                    'link_url' => $linkUrl,
                    'is_active' => $isActive,
                    'sort_order' => $sortOrder,
                ]);
                set_flash('success', 'Notification created successfully.');
            }
            redirect(BASE_URL . 'admin/notifications.php');
        }

        $notification = [
            'id' => $id,
            'title' => $title,
            'message' => $message,
            'link_label' => $linkLabel,
            'link_url' => $linkUrl,
            'is_active' => $isActive,
            'sort_order' => $sortOrder,
        ];
        $action = 'create';
    }

    if (isset($_POST['delete_notification'])) {
        $id = (int) ($_POST['id'] ?? 0);
        if (find_one('notifications', $id)) {
            $statement = $pdo->prepare('DELETE FROM notifications WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Notification deleted.');
        }
        redirect(BASE_URL . 'admin/notifications.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM notifications WHERE title LIKE :term OR message LIKE :term ORDER BY sort_order ASC, id DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $notifications = $statement->fetchAll();
} else {
    $notifications = find_all('notifications', 'sort_order ASC, id DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $notification ? 'Edit notification' : 'Add notification'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($notification['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Notification title
                    <input type="text" name="title" required value="<?= e($notification['title'] ?? ''); ?>">
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="<?= e((string) ($notification['sort_order'] ?? 0)); ?>">
                </label>
                <label>
                    Link label
                    <input type="text" name="link_label" value="<?= e($notification['link_label'] ?? ''); ?>" placeholder="See details">
                </label>
                <label>
                    Link URL
                    <input type="text" name="link_url" value="<?= e($notification['link_url'] ?? ''); ?>" placeholder="#events or https://...">
                </label>
            </div>
            <label>
                Message
                <textarea name="message" required><?= e($notification['message'] ?? ''); ?></textarea>
            </label>
            <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1" <?= !isset($notification['is_active']) || (int) $notification['is_active'] === 1 ? 'checked' : ''; ?>>
                <span>Show this notification on the website</span>
            </label>
            <button type="submit" name="save_notification">Save Notification</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/notifications.php?action=create">Add Notification</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search notifications
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search notification content">
            </label>
        </form>
        <?php if ($notifications): ?>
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
                    <?php foreach ($notifications as $row): ?>
                        <tr>
                            <td><?= e($row['title']); ?></td>
                            <td><?= (int) $row['is_active'] === 1 ? 'Active' : 'Hidden'; ?></td>
                            <td><?= e((string) $row['sort_order']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/notifications.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this notification?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_notification">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No notifications found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
