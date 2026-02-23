<?php
session_start();
require_once __DIR__ . '/db.php';

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: login.php'); // implement login.php separately
        exit;
    }
}

// Simple login helper (for testing only). In production, implement proper auth.
function adminLoginById(int $userId) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, username, role FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['role'] = $u['role'];
    }
}
?>