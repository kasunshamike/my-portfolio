<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
    redirect(asset_url('admin/testimonials.php'));
}

$id = (int)($_POST['id'] ?? 0);
if ($id) {
    getDB()->prepare('DELETE FROM testimonials WHERE id = ?')->execute([$id]);
    flash('success', 'Testimonial deleted.');
}
redirect(asset_url('admin/testimonials.php'));
