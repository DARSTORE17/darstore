<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Policies Manager';
$currentAdminPage = 'policies';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$policy = $editId ? find_one('policies', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_policy'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $summary = normalize_text($_POST['summary'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);

        if ($title === '' || $summary === '') {
            $errors[] = 'Please complete all policy fields.';
        }

        if (!$errors) {
            if ($id && $policy) {
                $statement = $pdo->prepare('UPDATE policies SET title = :title, summary = :summary, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'summary' => $summary,
                    'sort_order' => $sortOrder,
                    'id' => $id,
                ]);
                set_flash('success', 'Policy updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO policies (title, summary, sort_order, created_at) VALUES (:title, :summary, :sort_order, NOW())');
                $statement->execute([
                    'title' => $title,
                    'summary' => $summary,
                    'sort_order' => $sortOrder,
                ]);
                set_flash('success', 'Policy created successfully.');
            }
            redirect(BASE_URL . 'admin/policies.php');
        }

        $policy = compact('id', 'title', 'summary', 'sort_order');
        $action = 'create';
    }

    if (isset($_POST['delete_policy'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $statement = $pdo->prepare('DELETE FROM policies WHERE id = :id');
        $statement->execute(['id' => $id]);
        set_flash('success', 'Policy deleted.');
        redirect(BASE_URL . 'admin/policies.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM policies WHERE title LIKE :term OR summary LIKE :term ORDER BY sort_order ASC, id ASC');
    $statement->execute(['term' => '%' . $search . '%']);
    $policies = $statement->fetchAll();
} else {
    $policies = find_all('policies', 'sort_order ASC, id ASC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $policy ? 'Edit policy' : 'Add policy'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($policy['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Policy title
                    <input type="text" name="title" required value="<?= e($policy['title'] ?? ''); ?>">
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="<?= e((string) ($policy['sort_order'] ?? 0)); ?>">
                </label>
            </div>
            <label>
                Summary
                <textarea name="summary" required><?= e($policy['summary'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_policy">Save Policy</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/policies.php?action=create">Add Policy</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search policies
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search title or summary">
            </label>
        </form>
        <?php if ($policies): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Summary</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($policies as $row): ?>
                        <tr>
                            <td><?= e($row['title']); ?></td>
                            <td><?= e($row['summary']); ?></td>
                            <td><?= e((string) $row['sort_order']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/policies.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this policy?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_policy">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No policies found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
