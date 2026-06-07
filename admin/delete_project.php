<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
    flash('danger', 'Invalid request.');
    redirect(asset_url('admin/projects.php'));
}

$id = (int)($_POST['id'] ?? 0);
if ($id) {
    $stmt = getDB()->prepare('DELETE FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Project deleted.');
}
redirect(asset_url('admin/projects.php'));
