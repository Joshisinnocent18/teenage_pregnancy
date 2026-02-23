<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';

// Load CSS
echo '<link rel="stylesheet" href="admin_dashboard_users.css">';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Validation
    if (empty($username)) {
        $errors[] = 'Username is required.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }
    if (!in_array($role, ['admin','lgu','pho','staff'])) {
        $errors[] = 'Invalid role selected.';
    }

    // Check if username already exists
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = 'Username already exists.';
    }

    // If no errors, insert user
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
        $stmt->execute([$username, $password_hash, $role]);
        $success = 'User added successfully!';
    }
}
?>

<main class="dashboard-main">
    <div class="page-header">
        <h1 class="page-title">Add New User</h1>
        <div>
            <a class="btn btn-secondary" href="admin_dashboard_users.php">Back to Users</a>
        </div>
    </div>

    <div class="card" style="max-width: 500px; margin-top:16px;">
        <?php if ($errors): ?>
            <div style="color: red; margin-bottom: 12px;">
                <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div id="success-message" style="color: green; margin-bottom: 12px;"><?= $success ?></div>
        <?php endif; ?>

        <form method="post">
            <div style="margin-bottom: 12px;">
                <label>Username:</label>
                <input type="text" name="username" value="<?= isset($username) ? htmlspecialchars($username) : '' ?>" required style="width:100%; padding:8px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Password:</label>
                <input type="password" name="password" required style="width:100%; padding:8px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Role:</label>
                <select name="role" required style="width:100%; padding:8px;">
                    <option value="admin" <?= (isset($role) && $role === 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="lgu" <?= (isset($role) && $role === 'lgu') ? 'selected' : '' ?>>LGU</option>
                    <option value="pho" <?= (isset($role) && $role === 'pho') ? 'selected' : '' ?>>PHO</option>
                    <option value="staff" <?= (isset($role) && $role === 'staff') ? 'selected' : '' ?>>Staff</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add User</button>
        </form>
    </div>
</main>

<?php if ($success): ?>
<script>
    // Hide success message after 3 seconds
    setTimeout(() => {
        const msg = document.getElementById('success-message');
        if (msg) msg.style.display = 'none';
    }, 3000);
</script>
<?php endif; ?>
