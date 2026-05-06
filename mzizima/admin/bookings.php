<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Bookings';
$currentAdminPage = 'bookings';
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['delete_booking'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $statement = $pdo->prepare('DELETE FROM bookings WHERE id = :id');
        $statement->execute(['id' => $id]);
        set_flash('success', 'Booking deleted.');
        redirect(BASE_URL . 'admin/bookings.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM bookings WHERE name LIKE :term OR email LIKE :term OR service_type LIKE :term ORDER BY created_at DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $bookings = $statement->fetchAll();
} else {
    $bookings = find_all('bookings', 'created_at DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-toolbar">
    <form class="filters" method="get">
        <label>
            Search bookings
            <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search name, email, or service">
        </label>
    </form>

    <?php if ($bookings): ?>
        <div class="admin-table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Guests</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($bookings as $row): ?>
                    <tr>
                        <td>
                            <strong><?= e($row['name']); ?></strong><br>
                            <span class="muted"><?= e($row['email']); ?> • <?= e($row['phone']); ?></span>
                        </td>
                        <td><?= e($row['service_type']); ?></td>
                        <td><?= e(format_event_date($row['event_date'])); ?></td>
                        <td><?= e((string) $row['guests']); ?></td>
                        <td><?= e($row['message']); ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('Delete this booking?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                <button class="btn-danger btn-small" type="submit" name="delete_booking">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">No bookings found.</div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
