<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Events Manager';
$currentAdminPage = 'events';
$errors = [];
$action = $_GET['action'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$event = $editId ? find_one('events', $editId) : null;
$search = search_term();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['save_event'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = normalize_text($_POST['title'] ?? '');
        $location = normalize_text($_POST['location'] ?? '');
        $eventDate = normalize_text($_POST['event_date'] ?? '');
        $description = normalize_text($_POST['description'] ?? '');
        $imageUrl = normalize_text($_POST['image_url'] ?? '');

        if ($title === '' || $location === '' || $eventDate === '' || $description === '') {
            $errors[] = 'Please complete all event fields.';
        }

        $existing = $id ? find_one('events', $id) : null;
        $imageName = $existing['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_media($_FILES['image'], $errors);
            if ($upload && $upload['media_type'] !== 'image') {
                $errors[] = 'Event cover must be an image.';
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
                $statement = $pdo->prepare('UPDATE events SET title = :title, location = :location, event_date = :event_date, description = :description, image = :image WHERE id = :id');
                $statement->execute([
                    'title' => $title,
                    'location' => $location,
                    'event_date' => $eventDate,
                    'description' => $description,
                    'image' => $imageName,
                    'id' => $id,
                ]);
                set_flash('success', 'Event updated successfully.');
            } else {
                $statement = $pdo->prepare('INSERT INTO events (title, location, event_date, description, image, created_at) VALUES (:title, :location, :event_date, :description, :image, NOW())');
                $statement->execute([
                    'title' => $title,
                    'location' => $location,
                    'event_date' => $eventDate,
                    'description' => $description,
                    'image' => $imageName,
                ]);
                set_flash('success', 'Event created successfully.');
            }
            redirect(BASE_URL . 'admin/events.php');
        }

        $event = [
            'id' => $id,
            'title' => $title,
            'location' => $location,
            'event_date' => $eventDate,
            'description' => $description,
            'image' => $imageName,
        ];
        $action = 'create';
    }

    if (isset($_POST['delete_event'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = find_one('events', $id);
        if ($existing) {
            remove_uploaded_file($existing['image']);
            $statement = $pdo->prepare('DELETE FROM events WHERE id = :id');
            $statement->execute(['id' => $id]);
            set_flash('success', 'Event deleted.');
        }
        redirect(BASE_URL . 'admin/events.php');
    }
}

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM events WHERE title LIKE :term OR location LIKE :term ORDER BY event_date DESC');
    $statement->execute(['term' => '%' . $search . '%']);
    $events = $statement->fetchAll();
} else {
    $events = find_all('events', 'event_date DESC');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="form-card">
        <h2><?= $event ? 'Edit event' : 'Add event'; ?></h2>
        <?php if ($errors): ?>
            <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <input type="hidden" name="id" value="<?= e((string) ($event['id'] ?? 0)); ?>">
            <div class="form-grid">
                <label>
                    Event title
                    <input type="text" name="title" required value="<?= e($event['title'] ?? ''); ?>">
                </label>
                <label>
                    Location
                    <input type="text" name="location" required value="<?= e($event['location'] ?? ''); ?>">
                </label>
                <label>
                    Event date
                    <input type="date" name="event_date" required value="<?= e($event['event_date'] ?? ''); ?>">
                </label>
                <label>
                    Cover image upload
                    <input type="file" name="image" accept=".jpg,.jpeg,.png">
                </label>
            </div>
            <label>
                Cover image URL
                <input type="url" name="image_url" value="<?= e(($event['image'] ?? '') && is_external_url($event['image'] ?? '') ? $event['image'] : ''); ?>" placeholder="https://example.com/cover.jpg or social media link">
                <small class="muted">Supports direct image URLs (jpg, png, gif, webp) or social media links (Facebook, Instagram, Pinterest, Twitter/X, etc.).</small>
            </label>
            <?php if (!empty($event['image'])): ?>
                <p class="muted">Current image</p>
                <img class="media-preview" style="max-width:280px;border-radius:18px;" src="<?= e(image_url($event['image'] ?? null, default_event_image())); ?>" alt="<?= e($event['title'] ?? 'Event image'); ?>">
            <?php endif; ?>
            <label>
                Description
                <textarea name="description" required><?= e($event['description'] ?? ''); ?></textarea>
            </label>
            <button type="submit" name="save_event">Save Event</button>
        </form>
    </div>
<?php endif; ?>

<section class="section" style="padding-left:0;padding-right:0;">
    <div class="admin-toolbar">
        <div class="actions">
            <a class="btn btn-primary" href="<?= BASE_URL; ?>admin/events.php?action=create">Add New Event</a>
        </div>
        <form class="filters" method="get">
            <label>
                Search events
                <input type="text" name="q" value="<?= e($search); ?>" placeholder="Search title or location">
            </label>
        </form>
        <?php if ($events): ?>
            <div class="admin-table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($events as $row): ?>
                        <tr>
                            <td><?= e($row['title']); ?></td>
                            <td><?= e(format_event_date($row['event_date'])); ?></td>
                            <td><?= e($row['location']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= BASE_URL; ?>admin/events.php?action=edit&id=<?= e((string) $row['id']); ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this event?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                                        <input type="hidden" name="id" value="<?= e((string) $row['id']); ?>">
                                        <button class="btn-danger btn-small" type="submit" name="delete_event">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No events found.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
