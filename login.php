<?php
session_start();
require_once __DIR__ . '/db.php';

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        // Fetch user by username
        $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header('Location: admin_dashboard.php');
                    break;
                case 'staff':
                    header('Location: staff_dashboard.php');
                    break;
                case 'lgu':
                    header('Location: lgu_dashboard.php');
                    break;
                case 'pho':
                    header('Location: pho_dashboard.php');
                    break;
                default:
                    $login_error = "Invalid role.";
            }
            exit;
        } else {
            $login_error = "Invalid username or password.";
        }
    } else {
        $login_error = "Please enter both username and password.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Teenage Pregnancy Geomapping — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <div class="logo" aria-hidden="true">
            <img src="images/biliran-logo.png" alt="Biliran Logo" class="logo-img">
        </div>

        <h1>Teenage Pregnancy Geomapping</h1>
        <p class="lead">Comprehensive health data analysis platform for tracking and mapping.</p>

        <?php if ($login_error): ?>
            <div class="error"><?= htmlspecialchars($login_error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" class="login-form">
            <div class="form-row">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username" required>
            </div>
            <div class="form-row">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <div class="form-row">
                <button type="submit" class="btn">Sign In</button>
            </div>
        </form>
    </div>
</body>
</html>
