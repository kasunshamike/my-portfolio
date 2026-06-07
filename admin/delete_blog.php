<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
    redirect(asset_url('admin/blogs.php'));
}

$id = (int)($_POST['id'] ?? 0);
if ($id) {
    getDB()->prepare('DELETE FROM blog_posts WHERE id = ?')->execute([$id]);
    flash('success', 'Blog post deleted.');
}
redirect(asset_url('admin/blogs.php'));
