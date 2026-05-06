<?php
require_once __DIR__ . '/../includes/functions.php';

if (admin_logged_in()) {
    redirect(BASE_URL . 'admin/dashboard.php');
}

$error = get_flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = normalize_text($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $statement = $pdo->prepare('SELECT * FROM admin WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect(BASE_URL . 'admin/dashboard.php');
    }

    $error = 'Invalid login credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | <?= e(site_name()); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL; ?>assets/css/style.css">
</head>
<body class="login-screen">
    <div class="form-card login-card">
        <span class="eyebrow">Admin access</span>
        <h1>Login to dashboard</h1>
        <p class="muted">Use the seeded administrator account from the SQL setup file.</p>
        <?php if ($error): ?>
            <div class="alert error"><?= e($error); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
            <label>
                Username
                <input type="text" name="username" required>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
