<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/db.php';


// Show activity logs
$logs = $pdo->query('SELECT id, user_id, action, meta, created_at FROM activity_logs ORDER BY created_at DESC LIMIT 500')->fetchAll();
?>
<h2>Activity Logs</h2>
<table>
<thead><tr><th>Time</th><th>User ID</th><th>Action</th><th>Meta</th></tr></thead>
<tbody>
<?php foreach ($logs as $l): ?>
    <tr>
        <td><?=htmlspecialchars($l['created_at'])?></td>
        <td><?=htmlspecialchars($l['user_id'])?></td>
        <td><?=htmlspecialchars($l['action'])?></td>
        <td><?=htmlspecialchars($l['meta'])?></td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
