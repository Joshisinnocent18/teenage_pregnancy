<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';

// Load CSS
echo '<link rel="stylesheet" href="admin_dashboard_users.css">';

if (!isset($_GET['id'])) {
    header('Location: users.php');
    exit;
}

$id = (int)$_GET['id'];
$errors = [];
$success = '';

// Fetch user
$stmt = $pdo->prepare('SELECT id, username, role FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: users.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if (empty($username)) $errors[] = 'Username is required.';
    if (!in_array($role, ['admin','lgu','pho','staff'])) $errors[] = 'Invalid role selected.';

    // Check if username already exists for other users
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ? AND id != ?');
    $stmt->execute([$username, $id]);
    if ($stmt->fetchColumn() > 0) $errors[] = 'Username already exists.';

    if (empty($errors)) {
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET username = ?, password_hash = ?, role = ? WHERE id = ?');
            $stmt->execute([$username, $password_hash, $role, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE users SET username = ?, role = ? WHERE id = ?');
            $stmt->execute([$username, $role, $id]);
        }
        $success = 'User updated successfully!';
        // Refresh user data
        $stmt = $pdo->prepare('SELECT id, username, role FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<main class="dashboard-main">
    <div class="page-header">
        <h1 class="page-title">Edit User</h1>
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
                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required style="width:100%; padding:8px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Password: <small>(leave blank to keep current)</small></label>
                <input type="password" name="password" style="width:100%; padding:8px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Role:</label>
                <select name="role" required style="width:100%; padding:8px;">
                    <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="lgu" <?= ($user['role'] === 'lgu') ? 'selected' : '' ?>>LGU</option>
                    <option value="pho" <?= ($user['role'] === 'pho') ? 'selected' : '' ?>>PHO</option>
                    <option value="staff" <?= ($user['role'] === 'staff') ? 'selected' : '' ?>>Staff</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update User</button>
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
