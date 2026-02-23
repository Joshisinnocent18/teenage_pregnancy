<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';
include __DIR__ . '/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';
    if ($key) {
        $stmt = $pdo->prepare('INSERT INTO system_config (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
        $stmt->execute([$key, $value]);
    }
    header('Location: system_config.php');
    exit;
}

$configs = $pdo->query('SELECT `key`,`value` FROM system_config ORDER BY `key`')->fetchAll();
?>
<h2>System Configuration</h2>
<table>
<thead><tr><th>Key</th><th>Value</th></tr></thead>
<tbody>
<?php foreach ($configs as $c): ?>
    <tr><td><?=htmlspecialchars($c['key'])?></td><td><?=htmlspecialchars($c['value'])?></td></tr>
<?php endforeach; ?>
</tbody>
</table>

<h3>Add / Update Config</h3>
<form method="post">
    <label>Key: <input name="key"></label><br>
    <label>Value: <textarea name="value" rows="4"></textarea></label><br>
    <button>Save</button>
</form>

