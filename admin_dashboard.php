<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/db.php';

// Get patient count
try {
    $patientCount = (int) $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
} catch (Exception $e) {
    $patientCount = 0;
}

// Get barangay count
try {
    $barangayCount = (int) $pdo->query("SELECT COUNT(*) FROM barangay")->fetchColumn();
} catch (Exception $e) {
    $barangayCount = 0;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>

<header class="header">
    <div class="header-left"></div>
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="layout">
    <main class="main" style="width: 100%;"> <!-- Make main full width -->
        <h1 class="title">Dashboard</h1>

        <section class="grid">
            <div class="tile">
                <h3>Monitoring</h3>
                <a class="tile-item" href="admin_dashboard_cases_records.php">
                    View Cases
                    <span class="badge"><?= htmlspecialchars($patientCount) ?></span>
                </a>
            </div>

            <div class="tile">
                <h3>Barangays</h3>
                <a class="tile-item" href="admin_dashboard_barangays.php">
                    Manage Barangays
                    <span class="badge"><?= htmlspecialchars($barangayCount) ?></span>
                </a>
            </div>

            <div class="tile">
                <h3>Authentication</h3>
                <a class="tile-item" href="admin_dashboard_users.php">Users</a>
            </div>
        </section>

    </main>
</div>

</body>
</html>
