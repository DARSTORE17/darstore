<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Messages';
$currentAdminPage = 'messages';
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);

    if (isset($_POST['mark_read'])) {
        $statement = $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id');
        $statement->execute(['id' => $id]);
        set_flash('success', 'Message marked as read.');
        redirect(BASE_URL . 'admin/messages.php');
    }

    if (isset($_POST['delete_message'])) {
        $statement = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
        $statement->execute(['id' => $id]);
        set_flash('success', 'Message deleted.');
        redirect(BASE_URL . 'admin/messages.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM contact_messages WHERE name LIKE :term OR email LIKE :term OR message LIKE :term ORDER BY created_at DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $messages = $statement->fetchAll();
} else {
    $messages = find_all('contact_messages', 'created_at DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-toolbar">
    <form class="filters" method="get">
        <label>
            Search messages
            <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search name, email, or message">
        </label>
    </form>

    <?php if ($messages): ?>
        <div class="admin-message-grid">
            <?php foreach ($messages as $row): ?>
                <article class="admin-card admin-message-card<?= (int) $row['is_read'] === 0 ? ' unread' : ''; ?>">
                    <div class="admin-card-heading">
                        <div>
                            <h3><?= e($row['name']); ?></h3>
                            <span class="muted"><?= e($row['email']); ?> | <?= e(date('d M Y, H:i', strtotime($row['created_at']))); ?></span>
                        </div>
                        <?php if ((int) $row['is_read'] === 0): ?>
                            <span class="message-status">New</span>
                        <?php endif; ?>
                    </div>
                    <p><?= nl2br(e($row['message'])); ?></p>
                    <div class="table-actions">
                        <?php if ((int) $row['is_read'] === 0): ?>
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                <button class="btn-small" type="submit" name="mark_read">Mark Read</button>
                            </form>
                        <?php endif; ?>
                        <form method="post" onsubmit="return confirm('Delete this message?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                            <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                            <button class="btn-danger btn-small" type="submit" name="delete_message">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">No messages found.</div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
