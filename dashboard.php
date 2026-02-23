<?php
// Get role from URL parameter
$role = $_GET['role'] ?? '';

// Validate role
$valid_roles = ['Admin', 'PHO', 'LGU', 'Staff'];
if (!in_array($role, $valid_roles)) {
    header('Location: login.php');
    exit;
}

// Role-based content
$dashboard_title = $role . ' Dashboard';
$permissions = [
    'Admin' => 'Full system access: Manage users, view all data, configure system settings.',
    'PHO' => 'Provincial oversight: View provincial data, generate reports, monitor trends.',
    'LGU' => 'Municipality-level access: View local data, enter cases, manage barangay information.',
    'Staff' => 'Data entry and management: Enter new cases, update records, view assigned data.'
];
$role_description = $permissions[$role] ?? 'Access granted.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?=$dashboard_title?> — Teenage Pregnancy Geomapping & Forecasting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div style="display:flex; align-items:center; gap:16px;">
                <div class="logo" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 12h3v6H3zM9 6h3v12H9zM15 9h3v9h-3z" fill="white"/></svg>
                </div>
                <h1><?=$dashboard_title?></h1>
            </div>
            <div style="display:flex; align-items:center; gap:16px;">
                <span class="role-badge"><?=$role?></span>
                <button class="logout-btn" onclick="window.location.href='login.php'">Logout</button>
            </div>
        </div>

        <div class="stats">
            <div class="stat">
                <div class="stat-number">1,234</div>
                <div class="stat-label">Total Cases</div>
            </div>
            <div class="stat">
                <div class="stat-number">567</div>
                <div class="stat-label">This Month</div>
            </div>
            <div class="stat">
                <div class="stat-number">89</div>
                <div class="stat-label">Barangays</div>
            </div>
            <div class="stat">
                <div class="stat-number">12</div>
                <div class="stat-label">Municipalities</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h3>Geomapping View</h3>
                <p>Interactive map showing teenage pregnancy cases across regions. <?=$role === 'Admin' || $role === 'PHO' ? 'Full provincial view.' : 'Local municipality view.'?></p>
                <!-- Placeholder for map -->
                <div style="height:200px; background:#f1f5f9; border-radius:8px; display:flex; align-items:center; justify-content:center; color:var(--muted);">Map Placeholder</div>
            </div>

            <div class="card">
                <h3>Data Management</h3>
                <p><?=$role_description?></p>
                <?php if ($role === 'Staff' || $role === 'LGU'): ?>
                    <button style="margin-top:12px;" class="btn">Enter New Case</button>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>Reports & Analytics</h3>
                <p>Generate reports on trends and forecasts. <?=$role === 'Admin' ? 'Access to all reports.' : 'Limited to assigned areas.'?></p>
                <button style="margin-top:12px;" class="btn">View Reports</button>
            </div>

            <?php if ($role === 'Admin'): ?>
            <div class="card">
                <h3>System Administration</h3>
                <p>Manage users, configure settings, and oversee system operations.</p>
                <button style="margin-top:12px;" class="btn">Admin Panel</button>
            </div>
            <?php endif; ?>

            <div class="card">
                <h3>Recent Activity</h3>
                <p>Latest updates and notifications.</p>
                <ul style="margin-top:12px; padding-left:20px;">
                    <li>New case reported in Barangay X</li>
                    <li>Report generated for Municipality Y</li>
                    <li>System update completed</li>
                </ul>
            </div>
        </div>
    </div>

    <style>
        .btn{
            display:inline-block;
            padding:8px 16px;
            border-radius:6px;
            background:var(--accent);
            color:#fff;
            border:none;
            cursor:pointer;
            font-weight:600;
        }
        .btn:hover{
            background:#0284c7;
        }
    </style>
</body>
</html>
