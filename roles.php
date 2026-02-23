<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';
include __DIR__ . '/admin_header.php';

// Simple role listing/editing via config table
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';
    if ($key) {
        $stmt = $pdo->prepare('INSERT INTO system_config (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
        $stmt->execute([$key, $value]);
    }
    header('Location: roles.php');
    exit;
}

$configs = $pdo->query("SELECT `key`,`value` FROM system_config WHERE `key` LIKE 'role_%'")->fetchAll();
?>
<h2>Roles / Access Levels</h2>
<p>Store role definitions or permission metadata in system_config with keys like role_admin or role_user (JSON).</p>
<table>
    <thead><tr><th>Key</th><th>Value</th></tr></thead>
    <tbody>
    <?php foreach ($configs as $c): ?>
        <tr><td><?=htmlspecialchars($c['key'])?></td><td><?=htmlspecialchars($c['value'])?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Update Role Config</h3>
<form method="post">
    <label>Key: <input name="key" placeholder="role_admin"></label><br>
    <label>Value (JSON): <textarea name="value" rows="4" cols="40">{ "can_manage_users": true }</textarea></label><br>
    <button>Save</button>
</form>
