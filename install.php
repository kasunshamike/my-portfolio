<?php
/**
 * One-time setup — run after importing database.sql
 * Sets admin password to: Admin@123
 * DELETE this file after setup in production.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

$hash = password_hash('Admin@123', PASSWORD_DEFAULT);
$db = getDB();

$stmt = $db->prepare('SELECT id FROM admin_users WHERE username = ?');
$stmt->execute(['admin']);
if ($stmt->fetch()) {
    $upd = $db->prepare('UPDATE admin_users SET password = ? WHERE username = ?');
    $upd->execute([$hash, 'admin']);
    echo '<h2>Setup complete</h2>';
    echo '<p>Admin login: <strong>admin</strong> / <strong>Admin@123</strong></p>';
    echo '<p><a href="admin/login.php">Go to Admin Panel</a></p>';
    echo '<p style="color:red"><strong>Delete install.php now for security.</strong></p>';
} else {
    $ins = $db->prepare('INSERT INTO admin_users (username, password) VALUES (?, ?)');
    $ins->execute(['admin', $hash]);
    echo '<h2>Admin user created</h2><p>Login: admin / Admin@123</p>';
}
