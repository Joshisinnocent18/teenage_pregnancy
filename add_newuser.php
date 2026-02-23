<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';

// ensure CSS
echo '<link rel="stylesheet" href="admin_dashboard.css">';

$message = '';
$error = '';

// fetch enum role values from users.role (fallback)
$roles = [];
try {
    $stmt = $pdo->prepare("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'role'");
    $stmt->execute();
    $colType = $stmt->fetchColumn();
    if ($colType && preg_match("/^enum\((.*)\)$/i", $colType, $m)) {
        $vals = str_getcsv($m[1], ",", "'");
        foreach ($vals as $v) $roles[] = $v;
    }
} catch (Throwable $e) {
    // ignore, fallback below
}
if (empty($roles)) {
    $roles = ['admin','lgu','pho','staff'];
}

// handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($username === '' || $password === '' || $role === '') {
        $error = 'Please fill all required fields.';
    } elseif (!in_array($role, $roles, true)) {
        $error = 'Invalid role selected.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username, password_hash, role, created_at) VALUES (?, ?, ?, NOW())');
            $ins->execute([$username, $hash, $role]);
            // redirect back to users list after success
            header('Location: users.php');
            exit;
        } catch (Throwable $e) {
            error_log('Add user error: '.$e->getMessage());
            $error = 'Could not create user. Check logs.';
        }
    }
}
?>
<!-- inline CSS for this page -->
<style>
/* Add New User page styles (inline) */
.add-user-wrap{
    max-width:760px;
    background:#fff;
    border:1px solid rgba(15,30,50,0.06);
    border-radius:12px;
    padding:22px;
    margin:18px 12px;
    box-shadow:0 8px 20px rgba(18,38,63,0.04);
}
.add-user-wrap h2{
    margin:0 0 14px;
    font-size:20px;
    color:#0b2140;
    font-weight:700;
}

/* form layout */
.add-user-form{display:block;}
.add-user-form .form-group{
    margin-bottom:14px;
    display:flex;
    flex-direction:column;
}
.add-user-form label{
    font-weight:600;
    margin-bottom:6px;
    color:#222;
    font-size:14px;
}
.add-user-form input[type="text"],
.add-user-form input[type="password"],
.add-user-form select{
    width:420px;
    max-width:100%;
    padding:10px 12px;
    border:1px solid #e6e9ee;
    border-radius:8px;
    background:#fff;
    font-size:14px;
    transition:border-color .12s, box-shadow .12s;
}
.add-user-form input:focus,
.add-user-form select:focus{
    outline:none;
    border-color:#1e88ff;
    box-shadow:0 0 0 6px rgba(30,136,255,0.06);
}

/* actions */
.add-user-actions{
    margin-top:16px;
    display:flex;
    gap:10px;
    align-items:center;
}
.add-user-submit{
    padding:12px 28px;
    border-radius:10px;
    background:#0d6efd;
    color:#fff;
    font-weight:700;
    font-size:15px;
    border:none;
    cursor:pointer;
    box-shadow:0 8px 18px rgba(13,110,253,0.12);
}
.add-user-submit:hover{background:#0b5ed7;}

/* cancel button */
.add-user-actions .btn{
    background:#6c757d;
    border:none;
    color:#fff;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
}

/* messages/helpers */
.msg-success{margin-bottom:12px;padding:10px;border-radius:8px;background:#e6f6ea;color:#155724;}
.msg-error{margin-bottom:12px;padding:10px;border-radius:8px;background:#fdecea;color:#721c24;}
.helper{margin-top:6px;font-size:13px;color:#6c757d;}

/* responsive */
@media (max-width:640px){
    .add-user-wrap{padding:14px;margin:12px;}
    .add-user-form input[type="text"],
    .add-user-form input[type="password"],
    .add-user-form select{width:100%;}
    .add-user-actions{flex-direction:column;align-items:stretch;}
    .add-user-submit,.add-user-actions .btn{width:100%;padding:12px;}
}
</style>

<div class="add-user-wrap">
    <h2>Add New User</h2>

    <?php if ($message): ?>
        <div class="msg-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="msg-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="add-user-form" novalidate>
        <div class="form-group">
            <label for="username">Username:</label>
            <input id="username" name="username" type="text" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input id="password" name="password" type="password" required>
        </div>

        <div class="form-group">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">-- Select Role --</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= htmlspecialchars($r) ?>" <?= (isset($_POST['role']) && $_POST['role'] === $r) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="add-user-actions">
            <button type="submit" class="add-user-submit">Create User</button>
            <a href="users.php" class="btn" style="margin-left:8px;background:#6c757d;border:none;color:#fff;padding:10px 18px;border-radius:8px;">Cancel</a>
        </div>
    </form>
</div>

