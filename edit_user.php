<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';


$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, username, role FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    echo "<p>User not found.</p>";
    include __DIR__ . '/admin_footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $role = $_POST['role'] ?? 'user';
    if (!empty($_POST['password'])) {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET username = ?, password_hash = ?, role = ? WHERE id = ?');
        $stmt->execute([$username, $hash, $role, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE users SET username = ?, role = ? WHERE id = ?');
        $stmt->execute([$username, $role, $id]);
    }
    header('Location: users.php');
    exit;
}
?>
<!-- Inline CSS for edit user page (placed here per request) -->
<style>
/* Edit / Add User inline styles */
.edit-user-wrap {
    max-width: 760px;
    background: #fff;
    border: 1px solid rgba(15,30,50,0.06);
    border-radius: 12px;
    padding: 22px;
    margin: 18px 12px;
    box-shadow: 0 8px 20px rgba(18,38,63,0.04);
}
.edit-user-wrap h2 {
    margin: 0 0 14px;
    font-size: 20px;
    color: #0b2140;
    font-weight: 700;
}

/* Form layout */
.edit-user-form { display:block; }
.edit-user-form .form-group {
    margin-bottom: 14px;
    display: flex;
    flex-direction: column;
}
.edit-user-form label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #222;
    font-size: 14px;
}
.edit-user-form input[type="text"],
.edit-user-form input[type="password"],
.edit-user-form select {
    width: 420px;
    max-width: 100%;
    padding: 10px 12px;
    border: 1px solid #e6e9ee;
    border-radius: 8px;
    background: #fff;
    font-size: 14px;
    transition: border-color .12s, box-shadow .12s;
}
.edit-user-form input:focus,
.edit-user-form select:focus {
    outline: none;
    border-color: #1e88ff;
    box-shadow: 0 0 0 6px rgba(30,136,255,0.06);
}

/* Actions */
.edit-user-actions {
    margin-top: 16px;
    display: flex;
    gap: 10px;
    align-items: center;
}
.edit-user-submit {
    padding: 12px 28px;
    border-radius: 10px;
    background: #0d6efd;
    color: #fff;
    font-weight: 700;
    font-size: 15px;
    border: none;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(13,110,253,0.12);
}
.edit-user-submit:hover { background: #0b5ed7; }

/* Secondary button style for cancel */
.edit-user-actions .btn {
    background: #6c757d;
    border: none;
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
}

/* Messages and helper */
.msg-success { margin-bottom: 12px; padding: 10px; border-radius: 8px; background: #e6f6ea; color: #155724; }
.msg-error   { margin-bottom: 12px; padding: 10px; border-radius: 8px; background: #fdecea; color: #721c24; }
.helper { margin-top: 6px; font-size: 13px; color: #6c757d; }

/* Responsive */
@media (max-width: 640px) {
    .edit-user-wrap { padding: 14px; margin: 12px; }
    .edit-user-form input[type="text"],
    .edit-user-form input[type="password"],
    .edit-user-form select { width: 100%; }
    .edit-user-actions { flex-direction: column; align-items: stretch; }
    .edit-user-submit, .edit-user-actions .btn { width: 100%; padding: 12px; }
}
</style>

<div class="edit-user-wrap">
    <h2>Edit User #<?= htmlspecialchars($user['id']) ?></h2>

    <form method="post" class="edit-user-form" novalidate>
        <div class="form-group">
            <label for="username">Username:</label>
            <input id="username" name="username" type="text" value="<?= htmlspecialchars($user['username']) ?>" required />
        </div>

        <div class="form-group">
            <label for="password">New Password (leave blank to keep current):</label>
            <input id="password" name="password" type="password" />
            <div class="helper">Only enter a value to change the password.</div>
        </div>

        <div class="form-group">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                <option value="lgu" <?= $user['role'] === 'lgu' ? 'selected' : '' ?>>lgu</option>
                <option value="pho" <?= $user['role'] === 'pho' ? 'selected' : '' ?>>pho</option>
                <option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>staff</option>
            </select>
        </div>

        <div class="edit-user-actions">
            <button type="submit" class="edit-user-submit">Save Changes</button>
            <a href="users.php" class="btn" style="margin-left:8px;">Cancel</a>
        </div>
    </form>
</div>

<?php


